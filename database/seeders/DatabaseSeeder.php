<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Environment yang boleh berisi akun demo ber-password tetap (daftar akun di PANDUAN_DEMO.md). */
    public const DEMO_ENVIRONMENTS = ['local', 'testing', 'development'];

    /**
     * Seed the application's database focusing 100% on Dinas Perpustakaan dan Kearsipan (Dispusip).
     *
     * Seluruh seeder di bawah membuat akun dengan password yang tertulis di repositori
     * (mis. super admin admin@gmail.com / admin123). Karena itu seeder ini hanya berjalan di
     * environment demo. Di production/staging buat Super Admin pertama dengan
     * `php artisan app:create-super-admin {email}`.
     */
    public function run(): void
    {
        if (! app()->environment(self::DEMO_ENVIRONMENTS)) {
            $this->command?->error('DatabaseSeeder dilewati: seeder ini membuat akun demo dengan password yang diketahui umum.');
            $this->command?->line('Gunakan `php artisan app:create-super-admin {email}` untuk membuat Super Admin pertama.');

            return;
        }

        // Gambar dan dokumen contoh buatan; dilewati saat pengujian agar tidak menulis ke penyimpanan asli.
        if (! app()->runningUnitTests()) {
            $this->call(DemoSampleFilesSeeder::class);
        }

        // Hanya isi master kampus, sekolah, dan instansi Dispusip (tanpa data mahasiswa/pengajuan dummy).
        $this->call([
            SurabayaAndTopUniversitiesSeeder::class,
            MasterSchoolsSeeder::class,
            SchoolSnapshotSeeder::class,
            SurabayaAgenciesSeeder::class,
        ]);

        // Paket demo sering langsung dipakai sungguhan di laptop kantor: nyalakan cadangan harian sejak awal.
        if (! app()->runningUnitTests()) {
            $this->enableDailyBackups();
        }
    }

    private function enableDailyBackups(): void
    {
        $by = User::query()->where('role', 'super_admin')->orderBy('id')->first();
        if (! $by) {
            return;
        }

        app(SystemSettings::class)->save(
            ['keamanan.cadangan.aktif' => true, 'keamanan.cadangan.jarak_hari' => 1],
            $by,
            null,
            'Cadangan harian aktif sejak paket demo dibuat.',
        );
    }
}
