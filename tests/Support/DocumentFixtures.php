<?php

namespace Tests\Support;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Certificate;
use App\Models\Evaluation;
use App\Models\FinalReport;
use App\Models\InternshipGroup;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh tetap (nama fiktif) untuk tes pembanding keluaran dokumen resmi.
 * Semua nilai yang bisa berubah antar-jalan (token, nomor, tanggal) ditetapkan di sini.
 */
trait DocumentFixtures
{
    public const GOLDEN_CERTIFICATE_HASH = 'golden-hash-0000000000000000001';

    public const GOLDEN_CERTIFICATE_NUMBER = '400.14.5.4/0001/436.7.17/2026';

    public const GOLDEN_LETTER_TOKEN = 'golden-letter-token-000000000001';

    public const GOLDEN_LETTER_NUMBER = '500.12.2/001/436.7.14/2026';

    protected function makeAgencyUnit(): Unit
    {
        $agency = AgencyProfile::create([
            'government_name' => 'Pemerintah Kota Surabaya',
            'agency_name' => 'Dinas Perpustakaan dan Kearsipan',
            'signee_name' => 'Penandatangan Contoh, S.H., M.Si.',
            'signee_nip' => '00000000 000000 0 000',
            'signee_position' => 'Kepala Dinas',
            'city' => 'Surabaya',
        ]);

        return Unit::create([
            'agency_profile_id' => $agency->id,
            'name' => 'Bidang Pengelolaan Arsip',
            'quota' => 10,
        ]);
    }

    protected function makeStudent(University $univ, string $name, string $nim, string $email): User
    {
        $student = User::factory()->create([
            'name' => $name,
            'email' => $email,
            'role' => 'mahasiswa',
            'university_id' => $univ->id,
        ]);

        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => $nim,
            'phone' => '080000000000',
            'jurusan' => 'Manajemen',
            'fakultas' => 'Ekonomi dan Bisnis',
            'universitas' => $univ->name,
            'university_id' => $univ->id,
        ]);

        return $student;
    }

    /**
     * Pengajuan selesai lengkap dengan penilaian, laporan akhir disetujui, logbook, dan sertifikat disahkan.
     *
     * @param  string  $scheme  'mentor_only' atau 'dual_evaluation'
     */
    protected function makeCompletedPlacement(string $scheme = 'mentor_only', int $sequence = 1): Placement
    {
        $unit = $this->makeAgencyUnit();
        $dual = $scheme === 'dual_evaluation';
        $certificateNumber = str_replace('/0001/', '/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT).'/', self::GOLDEN_CERTIFICATE_NUMBER);

        $univ = University::create([
            'name' => 'Universitas Contoh',
            'evaluation_scheme' => $scheme,
            'weight_mentor' => $dual ? 40 : 100,
            'weight_lecturer' => $dual ? 60 : 0,
            'require_dpl' => $dual,
        ]);

        $student = $sequence === 1
            ? $this->makeStudent($univ, 'Peserta Contoh Satu', '0000000001', 'peserta.satu@example.test')
            : $this->makeStudent($univ, "Peserta Contoh {$sequence}", str_pad((string) $sequence, 10, '0', STR_PAD_LEFT), "peserta.{$sequence}@example.test");

        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => 'completed',
            'start_date' => '2026-08-10',
            'end_date' => '2026-10-10',
        ]);

        $placement = Placement::create([
            'application_id' => $application->id,
            'certificate_number' => $certificateNumber,
            'certificate_hash' => $sequence === 1 ? self::GOLDEN_CERTIFICATE_HASH : hash('sha256', "golden-certificate-{$sequence}"),
        ]);

        $scores = [
            'placement_id' => $placement->id,
            'nilai_disiplin' => 90,
            'nilai_kinerja' => 92,
            'nilai_laporan' => 94,
            'nilai_pembimbing' => 92,
            'nilai_akhir' => 92,
            'grade' => 'A',
            'status' => 'submitted',
        ];
        if ($dual) {
            $scores = array_merge($scores, [
                'score_mastery' => 80,
                'score_report' => 82,
                'score_attitude' => 84,
                'nilai_dosen' => 82,
                'nilai_akademik' => 82,
                'nilai_akhir' => 86,
            ]);
        }
        Evaluation::create($scores);

        FinalReport::create([
            'placement_id' => $placement->id,
            'file_path' => 'reports/contoh.pdf',
            'status' => 'approved',
        ]);

        Logbook::create([
            'placement_id' => $placement->id,
            'date' => '2026-08-11',
            'activity' => 'Merapikan arsip statis dinas',
            'status' => 'approved',
        ]);

        Certificate::create([
            'placement_id' => $placement->id,
            'certificate_number' => $certificateNumber,
            'file_path' => 'certificates/contoh.pdf',
            'approval_status' => 'approved',
            'issued_at' => '2026-11-20',
        ]);

        return $placement->fresh();
    }

    /**
     * Pengajuan berstatus diterima dengan token dan nomor surat tetap.
     * Nomor surat ditetapkan karena cadangan nomor di view memakai date('Y') asli.
     */
    protected function makeAcceptedApplication(bool $group = false): Application
    {
        $unit = $this->makeAgencyUnit();

        $univ = University::create([
            'name' => 'Universitas Contoh',
            'evaluation_scheme' => 'mentor_only',
        ]);

        $leader = $this->makeStudent($univ, 'Peserta Contoh Satu', '0000000001', 'peserta.satu@example.test');

        $attributes = [
            'user_id' => $leader->id,
            'unit_id' => $unit->id,
            'status' => 'accepted',
            'start_date' => '2026-12-01',
            'end_date' => '2027-01-31',
            'letter_number' => self::GOLDEN_LETTER_NUMBER,
            'letter_date' => '2026-11-20',
            'letter_token' => self::GOLDEN_LETTER_TOKEN,
        ];

        if (! $group) {
            return Application::create($attributes);
        }

        $internshipGroup = InternshipGroup::create([
            'code' => 'GRP-GOLDEN',
            'name' => 'Kelompok Contoh',
            'leader_user_id' => $leader->id,
            'unit_id' => $unit->id,
            'start_date' => '2026-12-01',
            'end_date' => '2027-01-31',
            'status' => 'accepted',
            'letter_number' => self::GOLDEN_LETTER_NUMBER,
            'letter_date' => '2026-11-20',
            'letter_token' => 'golden-group-token-0000000000001',
        ]);

        $leaderApplication = Application::create($attributes + [
            'group_id' => $internshipGroup->id,
            'role_in_group' => 'leader',
        ]);

        $member = $this->makeStudent($univ, 'Peserta Contoh Dua', '0000000002', 'peserta.dua@example.test');
        Application::create([
            'user_id' => $member->id,
            'unit_id' => $unit->id,
            'status' => 'accepted',
            'start_date' => '2026-12-01',
            'end_date' => '2027-01-31',
            'letter_number' => self::GOLDEN_LETTER_NUMBER,
            'letter_date' => '2026-11-20',
            'group_id' => $internshipGroup->id,
            'role_in_group' => 'member',
        ]);

        return $leaderApplication;
    }

    /**
     * Samakan bagian keluaran yang memang berubah antar-jalan tanpa mengubah isi dokumen.
     */
    /**
     * Golden direkam dengan id berurutan dari data awal migrasi (SQLite :memory: baru tiap tes). Di PostgreSQL, urutan id
     * tidak ikut dibatalkan rollback antar tes, jadi dikembalikan ke awal agar nomor dokumen sama.
     */
    protected function resetIdSequences(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $tables = DB::select("SELECT table_name FROM information_schema.columns
            WHERE table_schema = current_schema() AND column_name = 'id' AND column_default LIKE 'nextval%'");
        foreach ($tables as $row) {
            $table = $row->table_name;
            $next = (int) DB::table($table)->max('id') + 1;
            DB::statement('SELECT setval(pg_get_serial_sequence(?, ?), ?, false)', [$table, 'id', $next]);
        }
    }

    protected function normalizeHtml(string $html): string
    {
        // Pemuat gambar cadangan (onerror) hanya skrip peramban; tidak memengaruhi isi dokumen.
        $html = preg_replace('/\sonerror="[^"]*"/', '', $html);

        // Penanda versi cache gambar (?v=filemtime) berubah tiap berkas gambar disentuh.
        $html = preg_replace('/\?v=\d+/', '', $html);

        // Token CSRF dan nonce diacak tiap permintaan.
        $html = preg_replace('/(name="_token"\s+value=")[^"]*(")/', '$1$2', $html);
        $html = preg_replace('/(<meta name="csrf-token" content=")[^"]*(")/', '$1$2', $html);
        $html = preg_replace('/(nonce=")[^"]*(")/', '$1$2', $html);

        // Hak cipta halaman cek memakai date('Y') asli yang tidak ikut Carbon::setTestNow;
        // tanpa ini tes gagal begitu tahun berganti.
        $html = preg_replace('/©\s*\d{4}/u', '© TAHUN', $html);

        return trim(preg_replace('/\s+/', ' ', $html));
    }
}
