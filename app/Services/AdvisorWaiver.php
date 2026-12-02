<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Placement;
use App\Models\User;
use App\Support\EvaluationPolicy;
use App\Support\Setting;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Menilai peserta tanpa nilai DPL setelah tenggat, atas keputusan admin dengan alasan tertulis.
 */
class AdvisorWaiver
{
    public function eligible(Placement $placement, CarbonInterface $today): bool
    {
        try {
            if (Setting::get('alur.tanpa_dpl.aktif') !== true || $placement->advisor_waived_at) {
                return false;
            }

            $placement->loadMissing(['application.user', 'evaluation']);
            $application = $placement->application;
            if (! $application || ! $application->end_date) {
                return false;
            }

            $status = $application->status instanceof \BackedEnum ? $application->status->value : $application->status;
            if ($status !== 'active') {
                return false;
            }

            $university = $application->user ? app(UniversityResolver::class)->forUser($application->user) : null;
            $policy = EvaluationPolicy::for($university);
            if (! $policy->requiresAdvisor || $policy->isMentorOnly()) {
                return false;
            }

            if ($this->advisorScoreComplete($placement)) {
                return false;
            }

            $days = (int) Setting::get('alur.tanpa_dpl.tenggat_hari');
            $deadline = Carbon::parse($application->end_date)->startOfDay()->addDays(max($days, 0));

            return $today->copy()->startOfDay()->greaterThanOrEqualTo($deadline);
        } catch (\Throwable) {
            return false;
        }
    }

    public function canAct(User $user, Placement $placement): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        $agencyId = $placement->application?->unit?->agency_profile_id;
        $unitId = $placement->application?->unit_id;

        return $user->role === 'admin'
            && $user->agency_profile_id !== null
            && $agencyId !== null
            && (int) $user->agency_profile_id === (int) $agencyId
            && ($user->unit_id === null || (int) $user->unit_id === (int) $unitId);
    }

    public function apply(Placement $placement, User $by, string $reason): void
    {
        DB::transaction(function () use ($placement, $by, $reason) {
            // Kunci baris agar dua kiriman bersamaan tidak mencatat pengecualian dua kali.
            $locked = Placement::whereKey($placement->id)->lockForUpdate()->first();
            if (! $locked || $locked->advisor_waived_at) {
                return;
            }

            $placement->forceFill([
                'advisor_waived_at' => now(),
                'advisor_waived_by' => $by->id,
                'advisor_waived_reason' => $reason,
            ])->save();

            AuditLog::record('ADVISOR_WAIVED', 'Placement', $placement->id, ['reason' => $reason]);

            $placement->syncCompletionStatus();
        });
    }

    private function advisorScoreComplete(Placement $placement): bool
    {
        $eval = $placement->evaluation;
        if (! $eval) {
            return false;
        }

        return (float) $eval->nilai_dosen_calculated > 0
            || (float) ($eval->nilai_dosen ?? 0) > 0
            || (float) ($eval->nilai_akademik ?? 0) > 0;
    }
}
