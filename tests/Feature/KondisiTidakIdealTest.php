<?php

namespace Tests\Feature;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian pada kondisi tidak ideal yang mungkin terjadi saat aplikasi dipakai sehari-hari:
 * klik ganda, kuota habis, berkas palsu/terlalu besar, tanggal terbalik, isian kosong,
 * akses data milik orang lain, ID yang tidak ada, dan sesi yang sudah berakhir.
 * Setiap skenario memastikan sistem menolak dengan pesan yang jelas tanpa merusak data.
 */
class KondisiTidakIdealTest extends TestCase
{
    use RefreshDatabase;

    private AgencyProfile $agency;

    private University $univ;

    private Unit $unit;

    private User $mentor;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        $this->agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $this->univ = University::create(['name' => 'Universitas Uji', 'code' => 'UU']);
        $this->mentor = User::factory()->create(['role' => 'mentor', 'agency_profile_id' => $this->agency->id]);
        $this->unit = Unit::create(['agency_profile_id' => $this->agency->id, 'name' => 'Bidang Layanan', 'quota' => 5]);
        $this->student = $this->makeStudent('1');
    }

    private function makeStudent(string $nim): User
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'university_id' => $this->univ->id]);
        StudentProfile::create([
            'user_id' => $student->id, 'nim' => $nim, 'universitas' => 'Universitas Uji',
            'university_id' => $this->univ->id, 'jurusan' => 'TI', 'phone' => '08',
            'cv_path' => 'cv.pdf', 'id_card_path' => 'ktm.pdf',
        ]);

        return $student;
    }

    private function payload(array $override = []): array
    {
        $start = Carbon::now()->addMonth()->startOfMonth();

        return array_merge([
            'unit_id' => $this->unit->id,
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addMonths(2)->toDateString(),
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 100, 'application/pdf'),
        ], $override);
    }

    private function activePlacement(User $student): Placement
    {
        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $this->unit->id,
            'status' => 'active',
            'start_date' => Carbon::now()->subDays(10)->toDateString(),
            'end_date' => Carbon::now()->addDays(30)->toDateString(),
        ]);

        return Placement::create(['application_id' => $application->id, 'mentor_id' => $this->mentor->id]);
    }

    public function test_klik_ganda_saat_mengirim_pengajuan_hanya_menyimpan_satu_pengajuan(): void
    {
        $this->actingAs($this->student)->post(route('student.application.store'), $this->payload())
            ->assertSessionHasNoErrors()->assertSessionHas('success');

        // Tombol "Kirim" tertekan dua kali / koneksi lambat mengirim ulang permintaan yang sama
        $this->post(route('student.application.store'), $this->payload())->assertRedirect();

        $this->assertSame(1, Application::where('user_id', $this->student->id)->count());
    }

    public function test_kuota_bidang_yang_sudah_habis_menolak_pengajuan_baru(): void
    {
        $this->unit->update(['quota' => 1]);
        $this->activePlacement($this->makeStudent('2'));

        $this->actingAs($this->student)->post(route('student.application.store'), $this->payload())
            ->assertSessionHasErrors('unit_id');

        $this->assertSame(0, Application::where('user_id', $this->student->id)->count());
    }

    public function test_berkas_palsu_dan_terlalu_besar_ditolak(): void
    {
        $this->actingAs($this->student);

        // Berkas program (.exe) yang diganti namanya menjadi .pdf
        $palsu = UploadedFile::fake()->create('surat.pdf', 50, 'application/x-msdownload');
        $this->post(route('student.application.store'), $this->payload(['surat_pengantar' => $palsu]))
            ->assertSessionHasErrors('surat_pengantar');

        // Berkas jauh melebihi batas ukuran (50 MB)
        $besar = UploadedFile::fake()->create('proposal.pdf', 50 * 1024, 'application/pdf');
        $this->post(route('student.application.store'), $this->payload(['proposal_kampus' => $besar]))
            ->assertSessionHasErrors('proposal_kampus');

        $this->assertSame(0, Application::count());
    }

    public function test_tanggal_selesai_sebelum_tanggal_mulai_dan_tanggal_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->student);
        $start = Carbon::now()->addMonths(2)->startOfMonth();

        $this->post(route('student.application.store'), $this->payload([
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->subMonth()->toDateString(),
        ]))->assertSessionHasErrors('end_date');

        $this->post(route('student.application.store'), $this->payload([
            'start_date' => '2027-02-30',
            'end_date' => 'bukan-tanggal',
        ]))->assertSessionHasErrors(['start_date', 'end_date']);

        $this->assertSame(0, Application::count());
    }

    public function test_isian_wajib_kosong_atau_hanya_spasi_ditolak(): void
    {
        $this->actingAs($this->student)->post(route('student.application.store'), [])
            ->assertSessionHasErrors(['unit_id', 'start_date', 'end_date']);
        $this->assertSame(0, Application::count());

        $this->activePlacement($this->student);
        $this->post(route('student.logbook.store'), [
            'date' => Carbon::now()->subDay()->toDateString(),
            'activity' => '     ',
        ])->assertSessionHasErrors('activity');

        $this->assertSame(0, Logbook::count());
    }

    public function test_logbook_ditolak_bila_magang_belum_aktif(): void
    {
        Application::create([
            'user_id' => $this->student->id,
            'unit_id' => $this->unit->id,
            'status' => 'pending',
            'start_date' => Carbon::now()->addMonth()->toDateString(),
            'end_date' => Carbon::now()->addMonths(3)->toDateString(),
        ]);

        $this->actingAs($this->student)->post(route('student.logbook.store'), [
            'date' => Carbon::now()->toDateString(),
            'activity' => 'Mencoba mengisi logbook sebelum magang dimulai.',
        ]);

        $this->assertSame(0, Logbook::count());
    }

    public function test_akses_data_milik_mahasiswa_lain_dan_id_yang_tidak_ada_ditolak(): void
    {
        $other = $this->makeStudent('3');
        $placement = $this->activePlacement($other);
        $logbook = Logbook::create([
            'placement_id' => $placement->id,
            'date' => Carbon::now()->subDay()->toDateString(),
            'activity' => 'Kegiatan milik mahasiswa lain.',
            'attachment' => 'logbooks/lampiran.pdf',
        ]);
        Storage::disk('local')->put('logbooks/lampiran.pdf', 'isi');

        $this->actingAs($this->student)->get(route('logbooks.attachment', $logbook))->assertForbidden();
        $this->get(route('logbooks.attachment', 999999))->assertNotFound();
        $this->get('/verify-certificate/token-yang-tidak-pernah-ada')->assertNotFound();
    }

    public function test_sesi_berakhir_mengarahkan_ke_halaman_masuk_tanpa_kehilangan_data(): void
    {
        $this->post(route('student.application.store'), $this->payload())->assertRedirect(route('login'));
        $this->get(route('student.application.create'))->assertRedirect(route('login'));
        $this->post(route('student.logbook.store'), ['date' => Carbon::now()->toDateString(), 'activity' => 'Isian setelah sesi habis.'])
            ->assertRedirect(route('login'));

        $this->assertSame(0, Application::count());
    }
}
