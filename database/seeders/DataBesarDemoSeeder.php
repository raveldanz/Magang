<?php

namespace Database\Seeders;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data demo dalam jumlah besar untuk menguji aplikasi pada studi kasus sehari-hari
 * (ratusan mahasiswa, pengajuan di semua status, dan ribuan logbook).
 *
 * Seluruh data fiktif: instansi "Dinas Contoh Data Besar", email @demo-besar.test.
 * Jalankan (hanya environment demo):
 *   php artisan db:seed --class=DataBesarDemoSeeder
 * Jumlah mahasiswa bisa diatur lewat env DATA_BESAR_MAHASISWA (bawaan 500).
 * Aman dijalankan ulang: data lama dari seeder ini dihapus lebih dulu.
 */
class DataBesarDemoSeeder extends Seeder
{
    public const AGENCY_NAME = 'Dinas Contoh Data Besar';

    public const EMAIL_DOMAIN = 'demo-besar.test';

    /** Sebaran status pengajuan (persen), mendekati kondisi satu semester berjalan. */
    private const STATUS_SPREAD = [
        'pending' => 25,
        'waiting_approval' => 10,
        'accepted' => 10,
        'active' => 30,
        'completed' => 20,
        'rejected' => 5,
    ];

    private const FIRST_NAMES = ['Adi', 'Bunga', 'Citra', 'Dimas', 'Eka', 'Fajar', 'Gita', 'Hendra', 'Intan', 'Joko', 'Kirana', 'Lukman', 'Maya', 'Nanda', 'Oki', 'Putri', 'Rizky', 'Sari', 'Teguh', 'Umi', 'Vina', 'Wahyu', 'Yoga', 'Zahra'];

    private const LAST_NAMES = ['Pratama', 'Saputra', 'Lestari', 'Wijaya', 'Hidayat', 'Kusuma', 'Santoso', 'Rahmawati', 'Nugroho', 'Permata', 'Setiawan', 'Anggraini', 'Firmansyah', 'Maharani'];

    private const UNITS = ['Bidang Layanan Perpustakaan', 'Bidang Pengembangan Koleksi', 'Bidang Kearsipan', 'Bidang Literasi Digital', 'Sekretariat', 'Bidang Pelestarian Arsip'];

    private const ACTIVITIES = [
        'Membantu katalogisasi koleksi buku baru ke sistem.',
        'Mendigitalkan arsip surat masuk dan memberi metadata.',
        'Mendampingi pengunjung pada layanan referensi.',
        'Menyusun laporan statistik kunjungan mingguan.',
        'Memperbaiki data ganda pada basis data anggota.',
        'Menyiapkan materi kelas literasi digital untuk pelajar.',
        'Memilah dan memberi label arsip inaktif.',
        'Membuat poster informasi layanan untuk media sosial.',
    ];

    public function run(): void
    {
        if (! app()->environment(DatabaseSeeder::DEMO_ENVIRONMENTS)) {
            $this->command?->error('DataBesarDemoSeeder hanya untuk environment demo/pengujian.');

            return;
        }

        $total = max(1, (int) env('DATA_BESAR_MAHASISWA', 500));
        $started = microtime(true);

        DB::transaction(function () use ($total) {
            $this->clearPrevious();

            $agency = AgencyProfile::create(['agency_name' => self::AGENCY_NAME]);
            $units = collect(self::UNITS)->map(fn (string $name) => Unit::create([
                'agency_profile_id' => $agency->id,
                'name' => $name,
                'quota' => (int) ceil($total / count(self::UNITS)) + 10,
            ]));

            $mentors = $units->map(fn (Unit $unit, int $i) => User::create([
                'name' => 'Mentor '.$unit->name,
                'email' => 'mentor'.($i + 1).'@'.self::EMAIL_DOMAIN,
                'password' => Hash::make(User::DEFAULT_PASSWORD),
                'role' => 'mentor',
                'agency_profile_id' => $agency->id,
                'email_verified_at' => now(),
            ]));

            $universities = University::query()->orderBy('id')->limit(10)->get();
            if ($universities->isEmpty()) {
                $universities = collect([University::create(['name' => 'Universitas Contoh Data Besar', 'code' => 'UCDB'])]);
            }

            $password = Hash::make(User::DEFAULT_PASSWORD);
            $statuses = $this->statusSequence($total);
            $logbookRows = [];

            for ($i = 1; $i <= $total; $i++) {
                $university = $universities[$i % $universities->count()];
                $unitIndex = $i % $units->count();
                $name = self::FIRST_NAMES[$i % count(self::FIRST_NAMES)].' '.self::LAST_NAMES[intdiv($i, count(self::FIRST_NAMES)) % count(self::LAST_NAMES)];

                $student = User::create([
                    'name' => $name,
                    'email' => sprintf('mahasiswa%04d@%s', $i, self::EMAIL_DOMAIN),
                    'password' => $password,
                    'role' => 'mahasiswa',
                    'university_id' => $university->id,
                    'email_verified_at' => now(),
                ]);

                StudentProfile::create([
                    'user_id' => $student->id,
                    'nim' => sprintf('99%08d', $i),
                    'universitas' => $university->name,
                    'university_id' => $university->id,
                    'jurusan' => 'Informatika',
                    'phone' => sprintf('0812%08d', $i),
                ]);

                $status = $statuses[$i - 1];
                [$start, $end] = $this->periodFor($status, $i);

                $application = Application::create([
                    'user_id' => $student->id,
                    'unit_id' => $units[$unitIndex]->id,
                    'status' => $status,
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'rejection_note' => $status === 'rejected' ? 'Kuota bidang pada periode ini sudah terpenuhi.' : null,
                ]);

                if (in_array($status, ['accepted', 'active', 'completed'], true)) {
                    $placement = Placement::create([
                        'application_id' => $application->id,
                        'mentor_id' => $mentors[$unitIndex]->id,
                    ]);

                    if ($status !== 'accepted') {
                        $logbookRows = array_merge($logbookRows, $this->logbooksFor($placement->id, $start, $status === 'completed' ? $end : Carbon::yesterday()));
                    }
                }

                if (count($logbookRows) >= 500) {
                    DB::table('logbooks')->insert($logbookRows);
                    $logbookRows = [];
                }
            }

            if ($logbookRows !== []) {
                DB::table('logbooks')->insert($logbookRows);
            }
        });

        $this->command?->info(sprintf(
            'Data besar siap: %d mahasiswa, %d pengajuan, %d logbook (%.1f detik).',
            User::where('email', 'like', '%@'.self::EMAIL_DOMAIN)->where('role', 'mahasiswa')->count(),
            Application::whereHas('unit.agencyProfile', fn ($q) => $q->where('agency_name', self::AGENCY_NAME))->count(),
            DB::table('logbooks')->whereIn('placement_id', Placement::whereHas('application.unit.agencyProfile', fn ($q) => $q->where('agency_name', self::AGENCY_NAME))->select('id'))->count(),
            microtime(true) - $started,
        ));
    }

    private function clearPrevious(): void
    {
        $agencyIds = AgencyProfile::where('agency_name', self::AGENCY_NAME)->pluck('id');
        $userIds = User::where('email', 'like', '%@'.self::EMAIL_DOMAIN)->pluck('id');

        if ($agencyIds->isEmpty() && $userIds->isEmpty()) {
            return;
        }

        $unitIds = Unit::whereIn('agency_profile_id', $agencyIds)->pluck('id');
        $applicationIds = Application::whereIn('unit_id', $unitIds)->orWhereIn('user_id', $userIds)->pluck('id');
        $placementIds = Placement::whereIn('application_id', $applicationIds)->pluck('id');

        DB::table('logbooks')->whereIn('placement_id', $placementIds)->delete();
        Placement::whereIn('id', $placementIds)->get()->each->delete();
        Application::whereIn('id', $applicationIds)->delete();
        StudentProfile::whereIn('user_id', $userIds)->delete();
        User::whereIn('id', $userIds)->delete();
        Unit::whereIn('id', $unitIds)->delete();
        AgencyProfile::whereIn('id', $agencyIds)->delete();
    }

    /** @return list<string> */
    private function statusSequence(int $total): array
    {
        $sequence = [];
        foreach (self::STATUS_SPREAD as $status => $percent) {
            $sequence = array_merge($sequence, array_fill(0, (int) round($total * $percent / 100), $status));
        }

        $sequence = array_slice(array_pad($sequence, $total, 'pending'), 0, $total);
        mt_srand(2026);
        shuffle($sequence);

        return $sequence;
    }

    /** @return array{0: Carbon, 1: Carbon} */
    private function periodFor(string $status, int $i): array
    {
        $today = Carbon::today();
        $start = match ($status) {
            'active' => $today->copy()->subDays(20 + ($i % 40)),
            'completed' => $today->copy()->subMonths(5)->addDays($i % 30),
            default => $today->copy()->addDays(14 + ($i % 60)),
        };

        return [$start, $start->copy()->addMonths(3)];
    }

    /** @return list<array<string, mixed>> */
    private function logbooksFor(int $placementId, Carbon $from, Carbon $until): array
    {
        $rows = [];
        $now = now();
        $day = $from->copy();
        $n = 0;

        while ($day->lte($until) && $n < 60) {
            if ($day->isWeekday()) {
                $rows[] = [
                    'placement_id' => $placementId,
                    'date' => $day->toDateString(),
                    'activity' => self::ACTIVITIES[($placementId + $n) % count(self::ACTIVITIES)],
                    'status' => $day->lt(Carbon::today()->subDays(7)) ? 'approved' : 'pending',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $n++;
            }
            $day->addDay();
        }

        return $rows;
    }
}
