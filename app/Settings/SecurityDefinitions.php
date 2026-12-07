<?php

namespace App\Settings;

use App\Support\SecurityPolicy;

/**
 * Butir kategori Keamanan. Nilai bawaan butir yang berasal dari .env (kata sandi, sesi, token)
 * dibaca dari konfigurasi; selama Super Admin belum menyimpan nilai, konfigurasi tetap berlaku
 * (lihat App\Support\SecurityPolicy).
 */
final class SecurityDefinitions
{
    /** @return list<SettingDefinition> */
    public static function all(): array
    {
        $expiration = config('sanctum.expiration');
        $tokenDays = $expiration ? max(1, (int) round(((int) $expiration) / 1440)) : 0;

        return [
            new SettingDefinition(
                key: 'keamanan.akun.wajib_ganti_sandi', category: 'keamanan', section: 'akun',
                label: 'Wajib ganti kata sandi bawaan',
                help: 'Akun yang masih memakai kata sandi bawaan atau sementara harus menggantinya sebelum memakai fitur lain, termasuk masuk lewat API.',
                type: 'bool', default: (bool) config('auth.force_password_change'), rules: ['required', 'boolean'],
                usedIn: 'Semua halaman setelah masuk dan login API', keywords: ['password', 'kata sandi', 'sandi bawaan'],
            ),
            new SettingDefinition(
                key: 'keamanan.akun.sesi_menit', category: 'keamanan', section: 'akun',
                label: 'Keluar otomatis setelah tidak aktif (menit)',
                help: 'Pengguna harus masuk lagi bila tidak membuka halaman selama waktu ini. Cocok dipersingkat untuk komputer bersama di kantor.',
                type: 'int', default: (int) config('session.lifetime', 120), rules: ['required', 'integer', 'between:5,1440'],
                usedIn: 'Sesi login web', keywords: ['sesi', 'session', 'logout', 'keluar otomatis'],
            ),
            new SettingDefinition(
                key: 'keamanan.akun.token_hari', category: 'keamanan', section: 'akun',
                label: 'Masa berlaku token API (hari)',
                help: 'Token untuk aplikasi atau integrasi kedaluwarsa setelah jumlah hari ini sejak dibuat. Isi 0 agar token tidak kedaluwarsa.',
                type: 'int', default: $tokenDays, rules: ['required', 'integer', 'between:0,365'],
                usedIn: 'Login API (Sanctum)', keywords: ['token', 'api', 'sanctum'],
            ),
            new SettingDefinition(
                key: 'keamanan.akun.batas_login', category: 'keamanan', section: 'akun',
                label: 'Batas percobaan login salah',
                help: 'Jumlah percobaan salah untuk satu email dari satu alamat jaringan sebelum login ditahan sekitar satu menit.',
                type: 'int', default: 5, rules: ['required', 'integer', 'between:3,20'],
                usedIn: 'Halaman masuk dan login API', keywords: ['login', 'brute force', 'percobaan'],
            ),
            new SettingDefinition(
                key: 'keamanan.akun.login_as', category: 'keamanan', section: 'akun',
                label: 'Izinkan fitur Login As',
                help: 'Super Admin dapat masuk sebagai akun lain untuk memeriksa tampilannya. Bila dimatikan, tombol Login As disembunyikan; sesi Login As yang sedang berjalan tetap bisa diakhiri.',
                type: 'bool', default: true, rules: ['required', 'boolean'],
                usedIn: 'Tombol Login As di daftar akun, instansi, dan kampus', keywords: ['login as', 'impersonasi', 'penyamaran'],
                risky: true,
            ),
            new SettingDefinition(
                key: 'keamanan.pemeliharaan.aktif', category: 'keamanan', section: 'pemeliharaan',
                label: 'Nyalakan mode pemeliharaan',
                help: 'Selain Super Admin, semua pengguna melihat pesan pemeliharaan dan tidak bisa memakai aplikasi. Super Admin tetap bisa masuk untuk mematikannya.',
                type: 'bool', default: false, rules: ['required', 'boolean'],
                usedIn: 'Semua halaman dan API', keywords: ['maintenance', 'pemeliharaan', 'tutup sementara'],
                risky: true,
            ),
            new SettingDefinition(
                key: 'keamanan.pemeliharaan.pesan', category: 'keamanan', section: 'pemeliharaan',
                label: 'Pesan pemeliharaan',
                help: 'Ditampilkan kepada pengguna selama mode pemeliharaan menyala, misalnya perkiraan waktu selesai.',
                type: 'textarea', default: SecurityPolicy::DEFAULT_MAINTENANCE_MESSAGE, rules: ['required', 'string', 'max:1000'],
                usedIn: 'Halaman pemeliharaan', keywords: ['maintenance', 'pesan'],
            ),
        ];
    }
}
