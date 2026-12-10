<?php

use App\Console\Commands\SyncExternalInstitutions;
use App\Jobs\QueueHeartbeat;
use App\Services\SystemHealth;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sinkronisasi harian status magang mahasiswa (ACCEPTED -> ACTIVE saat tanggal mulai tiba,
// serta penutupan / pengingat magang yang melewati tanggal selesai). Waktu mengikuti APP_TIMEZONE (WIB).
Schedule::command('app:sync-internship-status')->dailyAt('00:05')->withoutOverlapping();

// Setiap sumber diperiksa tiap jam. Interval dihitung sejak sinkron penuh terakhir yang berhasil
// agar penjadwal dapat menyusul setelah perangkat kembali hidup atau jaringan tersambung.
Schedule::command('institutions:sync-external')->hourlyAt(30)
    ->when(fn () => SyncExternalInstitutions::isDue())
    ->withoutOverlapping(120)->runInBackground();

Schedule::command('institutions:sync-external --kind=college')->hourlyAt(45)
    ->when(fn () => SyncExternalInstitutions::isDue(kind: 'college'))
    ->withoutOverlapping(120)->runInBackground();

// Heartbeat tiap 5 menit: menandai scheduler hidup & mengirim job kecil untuk memastikan queue worker hidup.
// Statusnya tampil di dasbor Super Admin dan lewat `php artisan app:health`.
Schedule::call(function () {
    SystemHealth::recordSchedulerHeartbeat();
    QueueHeartbeat::dispatch();
})->everyFiveMinutes()->name('system-heartbeat')->withoutOverlapping();

// Terapkan revisi pengaturan sistem terjadwal (effective_at di masa depan) begitu waktunya tiba.
Schedule::command('settings:apply-scheduled')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('logbooks:approve-overdue')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('certificates:issue-eligible')->everyFiveMinutes()->withoutOverlapping();
// Cadangan database mengikuti Pengaturan Sistem (Keamanan); bawaannya mati sehingga perintah hanya memeriksa.
Schedule::command('app:backup-database')->hourlyAt(15)->withoutOverlapping();

// Pembersihan rutin supaya tabel tidak terus membesar bertahun-tahun tanpa perawatan manual.
Schedule::command('queue:prune-failed --hours=720')->dailyAt('02:10');
Schedule::command('sanctum:prune-expired --hours=24')->dailyAt('02:20');
Schedule::command('auth:clear-resets')->dailyAt('02:30');
