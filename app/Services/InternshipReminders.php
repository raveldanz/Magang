<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\SystemNotification;
use App\Support\Setting;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\DB;

final class InternshipReminders
{
    public function sendUpcoming(Carbon $today): void
    {
        $logbookInterval = (int) Setting::get('komunikasi.pengingat.logbook_hari');
        if ($logbookInterval > 0) {
            Application::where('status', ApplicationStatus::ACTIVE)
                ->where('start_date', '<=', $today->copy()->subDays($logbookInterval)->toDateString())
                ->where('end_date', '>=', $today->toDateString())
                ->whereHas('placement')->whereDoesntHave('placement.logbooks')
                ->eachById(function (Application $app) use ($logbookInterval, $today) {
                    $days = (int) Carbon::parse($app->start_date)->startOfDay()->diffInDays($today);
                    if ($days % $logbookInterval === 0 && $app->user_id) {
                        $this->once($app, $app->user_id, 'logbook', $today, fn () => SystemNotification::send(
                            'Logbook Magang Belum Diisi', 'Belum ada kegiatan yang tercatat pada logbook Anda. Silakan isi kegiatan magang.',
                            $app->user_id, null, route('student.logbook.index', [], false), 'Isi Logbook', 'warning', 'logbook'
                        ));
                    }
                });
        }

        $leadDays = (int) Setting::get('komunikasi.pengingat.penilaian_hari');
        if ($leadDays > 0) {
            Application::with(['placement.evaluation', 'user.studentProfile'])
                ->where('status', ApplicationStatus::ACTIVE)->whereHas('placement')
                ->where('start_date', '<=', $today->toDateString())
                ->where('end_date', $today->copy()->addDays($leadDays)->toDateString())
                ->eachById(function (Application $app) {
                    $placement = $app->placement;
                    foreach ($app->evaluationBlockers() as $role => $reason) {
                        $recipient = $role === 'mentor' ? ($placement->mentor_id ?? $placement->pembimbing_id) : $placement->academic_advisor_id;
                        if ($recipient) {
                            $this->once($app, $recipient, 'penilaian_'.$role, Carbon::parse($app->end_date), fn () => SystemNotification::send(
                                'Pengingat Penilaian Magang', "Magang {$app->user?->name} berakhir pada {$app->end_date}. {$reason}",
                                $recipient, null, route($role.'.evaluations.create', $placement->id, false), 'Buka Penilaian', 'warning', 'evaluation'
                            ));
                        }
                    }
                });
        }
    }

    public function once(Application $app, int $recipient, string $kind, Carbon $due, Closure $send): bool
    {
        return DB::transaction(function () use ($app, $recipient, $kind, $due, $send) {
            $inserted = DB::table('internship_reminder_deliveries')->insertOrIgnore([
                'application_id' => $app->id, 'user_id' => $recipient, 'kind' => $kind, 'due_date' => $due->toDateString(),
            ]);
            if ($inserted === 0) {
                return false;
            }

            $send();

            return true;
        });
    }
}
