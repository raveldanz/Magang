<?php

namespace App\Support;

use App\Services\Settings\SystemSettings;

/**
 * Satu pintu pembacaan pengaturan Keamanan.
 *
 * Butir yang dulu diatur lewat .env (wajib ganti sandi, lama sesi, masa token) hanya mengalahkan
 * konfigurasi bila Super Admin sudah menyimpan nilainya. Selama belum disimpan, perilaku mengikuti
 * konfigurasi persis seperti sebelum fitur ini ada.
 */
final class SecurityPolicy
{
    public const DEFAULT_MAINTENANCE_MESSAGE = 'Sistem sedang dalam pemeliharaan. Silakan coba lagi beberapa saat lagi.';

    public static function forcePasswordChange(): bool
    {
        return (bool) self::stored('keamanan.akun.wajib_ganti_sandi', (bool) config('auth.force_password_change'));
    }

    public static function sessionLifetime(): int
    {
        return max(1, (int) self::stored('keamanan.akun.sesi_menit', (int) config('session.lifetime', 120)));
    }

    /** Menit masa berlaku token Sanctum; null berarti tidak kedaluwarsa. */
    public static function tokenExpirationMinutes(): ?int
    {
        $days = self::stored('keamanan.akun.token_hari', null);

        if ($days === null) {
            $minutes = config('sanctum.expiration');

            return $minutes ? (int) $minutes : null;
        }

        return (int) $days > 0 ? (int) $days * 1440 : null;
    }

    public static function loginMaxAttempts(): int
    {
        return max(1, (int) Setting::get('keamanan.akun.batas_login'));
    }

    public static function loginAsEnabled(): bool
    {
        return (bool) Setting::get('keamanan.akun.login_as');
    }

    public static function maintenanceEnabled(): bool
    {
        return (bool) Setting::get('keamanan.pemeliharaan.aktif');
    }

    public static function maintenanceMessage(): string
    {
        $message = trim((string) Setting::get('keamanan.pemeliharaan.pesan'));

        return $message !== '' ? $message : self::DEFAULT_MAINTENANCE_MESSAGE;
    }

    private static function stored(string $key, mixed $fallback): mixed
    {
        try {
            $settings = app(SystemSettings::class);
            $settings->all();
            $stored = $settings->stored();
        } catch (\Throwable) {
            return $fallback;
        }

        return array_key_exists($key, $stored) ? $stored[$key] : $fallback;
    }
}
