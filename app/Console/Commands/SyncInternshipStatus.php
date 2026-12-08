<?php

namespace App\Console\Commands;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\SystemNotification;
use App\Services\InternshipReminders;
use App\Support\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SyncInternshipStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-internship-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Otomatisasi sinkronisasi status magang peserta dari ACCEPTED ke ACTIVE saat tanggal mulai magang tiba';

    /**
     * Execute the console command.
     */
    public function handle(InternshipReminders $reminders): int
    {
        $today = Carbon::today()->toDateString();
        $this->info("Memulai sinkronisasi status magang untuk tanggal: {$today}");

        $this->activateStartedInternships($today);
        $this->handleEndedInternships($reminders);
        $reminders->sendUpcoming(Carbon::parse($today));

        return Command::SUCCESS;
    }

    /**
     * ACCEPTED → ACTIVE saat tanggal mulai magang tiba (start_date <= today).
     */
    private function activateStartedInternships(string $today): void
    {
        $applications = Application::with('user.studentProfile', 'unit', 'group')
            ->where('status', ApplicationStatus::ACCEPTED)
            ->whereNotNull('start_date')
            ->whereDate('start_date', '<=', $today)
            ->get();

        if ($applications->isEmpty()) {
            $this->info('Tidak ada peserta magang berstatus ACCEPTED yang siap diaktifkan hari ini.');

            return;
        }

        $this->info("Ditemukan {$applications->count()} peserta magang yang siap bertransisi ke status ACTIVE.");

        $updatedCount = 0;
        foreach ($applications as $app) {
            if ($app->statusValue() === ApplicationStatus::ACCEPTED->value) {
                if ($app->autoActivateIfStarted('AUTO_ACTIVATE_INTERNSHIP')) {
                    $updatedCount++;
                    $this->line(" - Peserta Magang: {$app->user?->name} (ID: {$app->id}) -> Status diubah ke ACTIVE.");
                }
            }
        }

        $this->info("Sukses mengaktifkan {$updatedCount} peserta magang.");
    }

    /**
     * Magang ACTIVE yang tanggal selesainya sudah lewat:
     *  - bila syarat administratif (laporan ACC & nilai lengkap) SUDAH LENGKAP → transisi COMPLETED;
     *  - bila belum → tetap ACTIVE, beri status/flag peringatan "Menunggu Evaluasi Mentor/Kelulusan".
     */
    private function handleEndedInternships(InternshipReminders $reminders): void
    {
        $today = Carbon::today()->toDateString();
        $applications = Application::with(['user.studentProfile', 'placement.finalreport', 'placement.evaluation', 'placement.mentor', 'placement.pembimbing'])
            ->where('status', ApplicationStatus::ACTIVE)
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $today)
            ->get();

        $completed = 0;
        $interval = (int) Setting::get('komunikasi.pengingat.lewat_hari');
        $reminded = 0;

        foreach ($applications as $app) {
            $isComplete = $app->canBeCompleted()
                || ($app->placement && $app->placement->syncCompletionStatus() && $app->fresh()->statusValue() === ApplicationStatus::COMPLETED->value);

            if ($isComplete) {
                if ($app->statusValue() !== ApplicationStatus::COMPLETED->value) {
                    $app->update(['status' => ApplicationStatus::COMPLETED]);
                    AuditLog::record('AUTO_COMPLETE_INTERNSHIP', 'Application', $app->id, [
                        'student_name' => $app->user?->name,
                        'reason' => 'Masa magang berakhir dan syarat administratif lengkap (Auto-synced via scheduler)',
                    ]);
                }
                $completed++;
                $this->line(" - {$app->user?->name} (ID: {$app->id}) -> masa magang berakhir dan syarat lengkap: COMPLETED.");

                continue;
            }

            // Jika syarat administratif belum lengkap: status tetap ACTIVE, beri flag peringatan "Menunggu Evaluasi Mentor/Kelulusan"
            $daysPast = $app->daysPastEndDate();
            $this->line(" - Peserta Magang: {$app->user?->name} (ID: {$app->id}) -> Lewat {$daysPast} hari [Menunggu Evaluasi Mentor/Kelulusan]. Status tetap ACTIVE.");

            if ($interval < 1 || $daysPast < 1 || ($daysPast - 1) % $interval !== 0) {
                continue;
            }

            $missing = [];
            if ($app->completionReportRequired() && ! $app->has_approved_report) {
                $missing[] = 'laporan akhir belum disetujui';
            }
            if (! $app->has_complete_evaluation) {
                $missing[] = 'nilai evaluasi mentor lapangan belum lengkap';
            }
            if ($logbookBlocker = $app->completionLogbookBlocker()) {
                $missing[] = lcfirst(rtrim($logbookBlocker, '.'));
            }
            $missingText = $missing ? implode(' dan ', $missing) : 'kelengkapan kelulusan belum terpenuhi';

            $sent = $reminders->once($app, $app->user_id, 'lewat_peserta', Carbon::parse($today), fn () => SystemNotification::send(
                'Masa Magang Telah Berakhir',
                "Masa magang Anda telah berakhir {$daysPast} hari lalu [Menunggu Evaluasi Mentor/Kelulusan], karena {$missingText}. Segera lengkapi agar status kelulusan dan sertifikat dapat diterbitkan.",
                $app->user_id,
                null,
                route('student.final_report.index', [], false),
                'Lengkapi Sekarang',
                'warning',
                'application',
                '⏰'
            ));

            $mentor = $app->placement?->mentor ?? $app->placement?->pembimbing;
            if ($mentor) {
                $mentorSent = $reminders->once($app, $mentor->id, 'lewat_mentor', Carbon::parse($today), fn () => SystemNotification::send(
                    'Peserta Magang Melewati Masa Magang',
                    "Masa magang {$app->user?->name} berakhir {$daysPast} hari lalu [Menunggu Evaluasi Mentor/Kelulusan], namun {$missingText}. Mohon tinjau laporan akhir dan lengkapi evaluasi mentor lapangan.",
                    $mentor->id,
                    null,
                    route('mentor.dashboard', [], false),
                    'Buka Dasbor',
                    'warning',
                    'application',
                    '⏰'
                ));
                $sent = $sent || $mentorSent;
            }

            if ($sent) {
                $reminded++;
            }
        }

        $this->info("Masa magang berakhir: {$completed} diluluskan otomatis, {$reminded} pengingat dikirim.");
    }
}
