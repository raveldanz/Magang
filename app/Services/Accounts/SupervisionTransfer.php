<?php

namespace App\Services\Accounts;

use App\Models\AuditLog;
use App\Models\Placement;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Memindahkan peserta yang masih berjalan dari satu mentor lapangan ke mentor lain
 * (mentor pindah tugas, pensiun, atau cuti panjang). Riwayat peserta yang sudah selesai
 * tetap tercatat atas nama mentor lama.
 */
final class SupervisionTransfer
{
    /** Status pengajuan yang masih butuh mentor (belum selesai). */
    public const RUNNING_STATUSES = ['waiting_approval', 'accepted', 'active'];

    /**
     * @return Collection<int, Placement>
     */
    public function runningPlacements(User $mentor): Collection
    {
        return Placement::query()
            ->where(fn ($q) => $q->where('mentor_id', $mentor->id)->orWhere('pembimbing_id', $mentor->id))
            ->whereHas('application', fn ($q) => $q->whereIn('status', self::RUNNING_STATUSES))
            ->with('application.user:id,name')
            ->get();
    }

    /**
     * Mentor aktif lain di instansi yang sama (Admin Bidang hanya bidangnya).
     *
     * @return Collection<int, User>
     */
    public function candidates(User $source, ?User $actor = null): Collection
    {
        return User::query()
            ->whereIn('role', ['mentor', 'pembimbing'])
            ->where('status', 'active')
            ->whereKeyNot($source->id)
            ->where('agency_profile_id', $source->agency_profile_id)
            ->when($actor && ! $actor->isSuperAdmin() && $actor->unit_id, fn ($q) => $q->where('unit_id', $actor->unit_id))
            ->orderBy('name')
            ->get(['id', 'name', 'unit_id']);
    }

    /**
     * @return int jumlah peserta yang dipindahkan
     */
    public function transfer(User $source, User $target, User $actor): int
    {
        if (! $this->candidates($source, $actor)->contains('id', $target->id)) {
            throw new \InvalidArgumentException('Mentor tujuan harus mentor aktif lain di instansi yang sama.');
        }

        $moved = DB::transaction(function () use ($source, $target) {
            $count = 0;
            foreach ($this->runningPlacements($source) as $placement) {
                // Simpan per penempatan agar observer (Grup Bimbingan di chat) ikut diperbarui.
                if ((int) $placement->mentor_id === (int) $source->id) {
                    $placement->mentor_id = $target->id;
                }
                if ((int) $placement->pembimbing_id === (int) $source->id) {
                    $placement->pembimbing_id = $target->id;
                }
                $placement->save();
                $count++;
            }

            return $count;
        });

        if ($moved > 0) {
            AuditLog::record('MENTOR_STUDENTS_TRANSFER', 'User', $source->id, [
                'from' => $source->name,
                'to' => $target->name,
                'to_id' => $target->id,
                'count' => $moved,
                'by' => $actor->id,
            ]);
            SystemNotification::send(
                'Peserta bimbingan baru',
                "{$moved} peserta magang dipindahkan dari {$source->name} ke bimbingan Anda.",
                $target->id,
                null,
                route('mentor.dashboard'),
                'Lihat peserta',
            );
        }

        return $moved;
    }
}
