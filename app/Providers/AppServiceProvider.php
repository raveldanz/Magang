<?php

namespace App\Providers;

use App\Enums\AccountStatus;
use App\Enums\ApplicationStatus;
use App\Enums\FeedbackStatus;
use App\Models\Application;
use App\Models\Certificate;
use App\Models\SystemFeedback;
use App\Models\User;
use App\Observers\ApplicationLetterSnapshotObserver;
use App\Observers\CertificateSnapshotObserver;
use App\Services\Settings\SystemSettings;
use App\Settings\SettingRegistry;
use App\Support\SecurityPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingRegistry::class);
        $this->app->scoped(SystemSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        // Tombol Login As hanya tampil bila fiturnya diizinkan di Pengaturan Sistem (Keamanan).
        Blade::if('loginAs', fn (): bool => SecurityPolicy::loginAsEnabled());

        // Salinan pengaturan dokumen dibuat saat sertifikat disahkan / pengajuan diterima,
        // agar perubahan pengaturan setelah terbit tidak mengubah dokumen yang sudah jadi.
        Certificate::observe(CertificateSnapshotObserver::class);
        Application::observe(ApplicationLetterSnapshotObserver::class);
        // Login API: batas percobaan per menit per (email + IP) mengikuti Pengaturan Sistem (bawaan 5) agar brute force satu akun tertahan,
        // tapi ratusan mahasiswa di satu jaringan kampus (IP sama) tetap bisa login bersamaan.
        // Batas longgar per IP (300/menit) hanya untuk menahan serangan massal.
        RateLimiter::for('api-login', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute(SecurityPolicy::loginMaxAttempts())->by('email:'.$email.'|'.$request->ip()),
                Limit::perMinute(300)->by('ip:'.$request->ip()),
            ];
        });

        // Halaman verifikasi QR publik: token sudah acak 32 karakter (tidak bisa ditebak),
        // jadi batas ini hanya pengaman beban. Dibuat longgar karena banyak orang bisa
        // scan dari satu jaringan (Wi-Fi kampus / kantor) pada saat yang sama.
        RateLimiter::for('verify-qr', fn (Request $request) => Limit::perMinute(600)->by($request->ip()));

        // Kolom status akun & tiket feedback berjenis teks biasa (tanpa CHECK constraint di database):
        // tolak nilai di luar enum saat disimpan, agar nilai hantu seperti "on_leave"/"submitted" tidak bisa masuk.
        // Status pengajuan dijaga cast enum di model; status logbook & laporan dijaga CHECK constraint.
        // Closure sengaja tanpa nilai kembali: listener saving yang mengembalikan false membatalkan penyimpanan.
        User::saving(function (User $user): void {
            if ($user->isDirty('status')) {
                AccountStatus::assertValid($user->status);
            }
        });
        SystemFeedback::saving(function (SystemFeedback $feedback): void {
            if ($feedback->isDirty('status')) {
                FeedbackStatus::assertValid($feedback->status);
            }
        });

        // View Composer untuk Navigasi: Notifikasi lonceng & badge unread
        View::composer('layouts.navigation', function ($view): void {
            $user = Auth::user();
            if (! $user) {
                return;
            }

            $unreadCount = 0;
            if ($user->isSupervisor()) {
                $waitingApps = Application::where('status', ApplicationStatus::WAITING_APPROVAL->value)->count();
                $waitingCerts = Certificate::where('approval_status', 'waiting_approval')->count();
                $unreadCount = $waitingApps + $waitingCerts;
            }

            $view->with('unreadCount', $unreadCount);
        });
    }
}
