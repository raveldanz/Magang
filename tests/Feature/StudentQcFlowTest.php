<?php

namespace Tests\Feature;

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
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Temuan QC peran Mahasiswa (16 Nov 2026):
 *  - tanggal pengajuan/logbook yang tidak masuk akal diterima,
 *  - catatan penolakan mentor tidak tampil di daftar logbook,
 *  - laporan berstatus revisi bisa dikirim ulang tanpa berkas baru,
 *  - mengganti dokumen profil menghapus berkas yang masih dipakai pengajuan lama,
 *  - dashboard menawarkan unduh sertifikat padahal sertifikat belum diterbitkan.
 */
class StudentQcFlowTest extends TestCase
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

        $this->agency = AgencyProfile::create(['agency_name' => 'Dinas A']);
        $this->univ = University::create(['name' => 'Universitas Uji', 'code' => 'UU']);
        $this->mentor = User::factory()->create(['role' => 'mentor', 'agency_profile_id' => $this->agency->id]);
        $this->unit = Unit::create(['agency_profile_id' => $this->agency->id, 'name' => 'Bidang Aptika', 'quota' => 5]);
        $this->student = User::factory()->create(['role' => 'mahasiswa', 'university_id' => $this->univ->id]);
        StudentProfile::create(['user_id' => $this->student->id, 'nim' => '1', 'universitas' => 'Universitas Uji', 'university_id' => $this->univ->id, 'jurusan' => 'TI', 'phone' => '08', 'cv_path' => 'documents/student-profiles/cv.pdf', 'id_card_path' => 'documents/student-profiles/ktm.pdf']);
    }

    private function placement(string $status = 'active', array $data = []): Placement
    {
        $application = Application::create([
            'user_id' => $this->student->id,
            'unit_id' => $this->unit->id,
            'status' => $status,
            'start_date' => Carbon::now()->subDays(10)->toDateString(),
            'end_date' => Carbon::now()->addDays(30)->toDateString(),
        ]);

        return Placement::create(array_merge(['application_id' => $application->id, 'mentor_id' => $this->mentor->id], $data));
    }

    private function applicationPayload(string $start, string $end): array
    {
        $this->student->studentProfile->update(['cv_path' => 'cv.pdf', 'id_card_path' => 'ktm.pdf']);

        return [
            'unit_id' => $this->unit->id,
            'start_date' => $start,
            'end_date' => $end,
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 100, 'application/pdf'),
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 100, 'application/pdf'),
        ];
    }

    public function test_closed_period_blocks_new_applications_and_preserves_the_rejected_period_on_revision(): void
    {
        app(SystemSettings::class)->save(['pendaftaran.pengajuan.mode' => 'tutup'], User::factory()->create(['role' => 'super_admin']));
        $this->actingAs($this->student)->get(route('student.application.create'))
            ->assertOk()->assertSee('Periode pengajuan magang baru sedang ditutup');
        foreach (['student.application.store', 'student.group.create', 'student.group.submit'] as $route) {
            $this->post(route($route))->assertSessionHas('error', 'Periode pengajuan magang baru sedang ditutup.');
        }
        $this->assertDatabaseCount('applications', 0);
        $previous = Application::create([
            'user_id' => $this->student->id,
            'unit_id' => $this->unit->id,
            'status' => 'rejected',
            'start_date' => '2027-01-01',
            'end_date' => '2027-03-01',
        ]);
        $payload = $this->applicationPayload('2028-01-01', '2028-03-01');
        $this->post(route('student.application.store'), ['revision_id' => $previous->id + 1] + $payload)
            ->assertSessionHas('error');
        $this->assertDatabaseCount('applications', 1);
        $this->post(route('student.application.store'), ['revision_id' => $previous->id] + $payload)
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertSame('2027-01-01', Application::latest('id')->firstOrFail()->start_date);
    }

    public function test_closed_unit_rejects_direct_individual_and_group_requests_without_consuming_quota(): void
    {
        $this->unit->update(['accepting_applications' => false]);
        $payload = $this->applicationPayload('2027-01-01', '2027-03-01');
        $this->actingAs($this->student)->post(route('student.application.store'), $payload)->assertSessionHasErrors('unit_id');
        $this->post(route('student.group.create'), $payload)->assertSessionHasErrors('unit_id');
        $this->assertDatabaseCount('applications', 0);
        $this->assertDatabaseCount('internship_groups', 0);
        $this->assertSame($this->unit->quota, $this->unit->fresh()->remaining_quota);
    }

    public function test_custom_application_instructions_are_shown_as_plain_text(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->get('/admin/pengaturan-sistem/pendaftaran/petunjuk')->assertOk()->assertSee('settings[pendaftaran.petunjuk.teks]', false);
        $instructions = "Siapkan berkas.\n<b>Periksa kembali.</b>";
        $this->post(route('admin.system_settings.store'), ['settings' => ['pendaftaran.petunjuk.teks' => $instructions], 'berlaku' => 'sekarang'])->assertSessionHasNoErrors();
        $this->actingAs($this->student)->get(route('student.application.create'))->assertOk()->assertSee($instructions)->assertDontSee('<b>Periksa kembali.</b>', false);
    }

    public function test_both_campus_documents_are_required_separately(): void
    {
        foreach (['surat_pengantar', 'proposal_kampus'] as $missing) {
            $payload = $this->applicationPayload('2026-01-01', '2026-03-01');
            unset($payload[$missing]);
            $this->actingAs($this->student)->post(route('student.application.store'), $payload)
                ->assertSessionHasErrors($missing);
        }

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_pengajuan_menerima_tanggal_lampau_dengan_durasi_minimal_satu_bulan_kalender(): void
    {
        $this->actingAs($this->student)
            ->post(route('student.application.store'), $this->applicationPayload('2020-01-31', '2020-02-28'))
            ->assertSessionHasErrors(['end_date' => 'Periode magang minimal 1 bulan sejak tanggal mulai.']);

        $this->actingAs($this->student)
            ->post(route('student.application.store'), $this->applicationPayload('2020-01-31', '2020-02-29'))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Application::count());
    }

    public function test_pengajuan_dengan_periode_lebih_dari_satu_tahun_ditolak(): void
    {
        $start = Carbon::now()->addDays(5);

        $this->actingAs($this->student)
            ->post(route('student.application.store'), $this->applicationPayload($start->toDateString(), $start->copy()->addYears(36)->toDateString()))
            ->assertSessionHasErrors(['end_date' => 'Periode magang paling lama 1 tahun sejak tanggal mulai.']);

        $this->assertSame(0, Application::count());

        $this->actingAs($this->student)
            ->post(route('student.application.store'), $this->applicationPayload($start->toDateString(), $start->copy()->addMonths(3)->toDateString()))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Application::count());
    }

    public function test_kelompok_menerima_tanggal_lampau_dengan_durasi_minimal_satu_bulan_kalender(): void
    {
        $this->student->studentProfile->update(['cv_path' => 'a.pdf', 'transcript_path' => 'b.pdf', 'id_card_path' => 'c.pdf']);

        $this->actingAs($this->student)
            ->post(route('student.group.create'), ['unit_id' => $this->unit->id, 'start_date' => '2019-01-31', 'end_date' => '2019-02-27', 'name' => 'Tim Lampau'])
            ->assertSessionHasErrors('end_date');

        $this->actingAs($this->student)
            ->post(route('student.group.create'), ['unit_id' => $this->unit->id, 'start_date' => '2019-01-31', 'end_date' => '2019-02-28', 'name' => 'Tim Lampau'])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Application::count());
    }

    public function test_pengajuan_memakai_batas_bulan_dan_tanggal_hari_ini_wib(): void
    {
        $this->travelTo(Carbon::parse('2027-03-30 17:00:01', 'UTC'));
        app(SystemSettings::class)->save([
            'pendaftaran.durasi.min_bulan' => 2,
            'pendaftaran.durasi.maks_bulan' => 3,
            'pendaftaran.durasi.boleh_mulai_lampau' => false,
        ], User::factory()->create(['role' => 'super_admin']));
        $this->actingAs($this->student)->get(route('student.application.create'))
            ->assertOk()->assertSee('min="2027-03-31"', false)->assertSee('2–3 bulan');
        foreach (['student.application.store', 'student.group.create'] as $route) {
            $this->post(route($route), $this->applicationPayload('2027-03-30', '2027-05-30'))->assertSessionHasErrors('start_date');
            $this->post(route($route), $this->applicationPayload('2027-03-31', '2027-05-30'))->assertSessionHasErrors('end_date');
            $this->post(route($route), $this->applicationPayload('2027-03-31', '2027-07-01'))->assertSessionHasErrors('end_date');
        }
        $this->post(route('student.application.store'), $this->applicationPayload('2027-03-31', '2027-06-30'))
            ->assertSessionHasNoErrors()->assertSessionHas('success');
    }

    public function test_batas_satu_tahun_lama_menerima_satu_maret_setelah_29_februari(): void
    {
        $this->actingAs($this->student)->post(route('student.application.store'), $this->applicationPayload('2028-02-29', '2029-03-02'))
            ->assertSessionHasErrors('end_date');
        $this->post(route('student.application.store'), $this->applicationPayload('2028-02-29', '2029-03-01'))
            ->assertSessionHasNoErrors()->assertSessionHas('success');
    }

    public function test_draf_kelompok_diperiksa_kembali_saat_durasi_maksimum_dipendekkan(): void
    {
        $this->actingAs($this->student)->post(route('student.group.create'), [
            'unit_id' => $this->unit->id, 'start_date' => '2027-01-01', 'end_date' => '2027-04-01',
        ])->assertSessionHas('success');
        $group = InternshipGroup::sole();
        $member = User::factory()->create(['role' => 'mahasiswa', 'university_id' => $this->univ->id]);
        $member->studentProfile()->create([
            'nim' => '2', 'universitas' => $this->univ->name, 'jurusan' => 'TI', 'phone' => '08123456789',
            'cv_path' => 'cv.pdf', 'id_card_path' => 'ktm.pdf',
        ]);
        $this->actingAs($member)->post(route('student.group.join'), ['group_code' => $group->code])->assertSessionHas('success');
        app(SystemSettings::class)->save(['pendaftaran.durasi.maks_bulan' => 2], User::factory()->create(['role' => 'super_admin']));
        $this->actingAs($this->student)->get(route('student.application.create'))->assertOk()
            ->assertSee('Periode magang paling lama 2 bulan sejak tanggal mulai.')->assertDontSee('Kirim Pengajuan Kelompok Sekarang');
        $this->post(route('student.group.submit'))->assertSessionHasErrors('anggota');
        $this->assertSame('draft', $group->fresh()->status);
    }

    public function test_revisi_terverifikasi_mempertahankan_tanggal_setelah_kebijakan_berubah(): void
    {
        $previous = Application::create([
            'user_id' => $this->student->id, 'unit_id' => $this->unit->id, 'status' => 'rejected',
            'start_date' => '2020-02-15', 'end_date' => '2020-03-15',
        ]);
        app(SystemSettings::class)->save([
            'pendaftaran.durasi.min_bulan' => 3,
            'pendaftaran.durasi.boleh_mulai_lampau' => false,
        ], User::factory()->create(['role' => 'super_admin']));
        $this->actingAs($this->student)->post(route('student.application.store'), ['revision_id' => $previous->id] + $this->applicationPayload('2027-01-01', '2027-05-01'))
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertDatabaseHas('applications', ['status' => 'pending', 'start_date' => '2020-02-15', 'end_date' => '2020-03-15']);
    }

    public function test_logbook_menolak_tanggal_masa_depan_dan_sebelum_magang(): void
    {
        $placement = $this->placement();

        $this->actingAs($this->student)
            ->post(route('student.logbook.store'), ['date' => Carbon::now()->addYears(4)->toDateString(), 'activity' => 'Kegiatan dengan tanggal masa depan.'])
            ->assertSessionHasErrors(['date' => 'Tanggal kegiatan tidak boleh melewati hari ini.']);

        $this->actingAs($this->student)
            ->post(route('student.logbook.store'), ['date' => '1990-01-01', 'activity' => 'Kegiatan dengan tanggal sangat lampau.'])
            ->assertSessionHasErrors(['date' => 'Tanggal kegiatan tidak boleh sebelum periode magang Anda dimulai.']);

        $this->assertSame(0, Logbook::count());

        $this->actingAs($this->student)
            ->post(route('student.logbook.store'), ['date' => Carbon::now()->subDays(2)->toDateString(), 'activity' => 'Kegiatan dua hari yang lalu.'])
            ->assertSessionHasNoErrors();

        $log = Logbook::where('placement_id', $placement->id)->firstOrFail();

        $this->actingAs($this->student)
            ->put(route('student.logbook.update', $log->id), ['date' => Carbon::now()->addYear()->toDateString(), 'activity' => 'Mengubah tanggal ke masa depan.'])
            ->assertSessionHasErrors('date');
    }

    public function test_catatan_penolakan_mentor_tampil_di_daftar_logbook_mahasiswa(): void
    {
        $placement = $this->placement();
        Logbook::create([
            'placement_id' => $placement->id,
            'date' => Carbon::now()->subDay()->toDateString(),
            'activity' => 'Kegiatan harian.',
            'status' => 'rejected',
            'feedback' => 'Uraian terlalu singkat, jelaskan pekerjaannya.',
        ]);

        $this->actingAs($this->student)->get(route('student.logbook.index'))
            ->assertOk()
            ->assertSee('Catatan Mentor:')
            ->assertSee('Uraian terlalu singkat, jelaskan pekerjaannya.');
    }

    public function test_laporan_berstatus_revisi_wajib_berkas_baru(): void
    {
        $placement = $this->placement('active', ['academic_advisor_id' => User::factory()->create(['role' => 'dosen', 'university_id' => $this->univ->id])->id]);
        $report = FinalReport::create([
            'placement_id' => $placement->id,
            'title' => 'Judul Lama',
            'file_path' => 'final_reports/lama.pdf',
            'final_report_path' => 'final_reports/lama.pdf',
            'status' => 'revision',
            'feedback' => 'Bab 4 belum lengkap.',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.final_report.store'), ['title' => 'Judul Lama'])
            ->assertSessionHasErrors('file_laporan');

        $report->refresh();
        $this->assertSame('revision', $report->status);
        $this->assertSame('Bab 4 belum lengkap.', $report->feedback);

        $this->actingAs($this->student)
            ->post(route('student.final_report.store'), ['file_laporan' => UploadedFile::fake()->create('revisi.pdf', 200, 'application/pdf')])
            ->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertSame('pending', $report->status);
        $this->assertNull($report->feedback);
        $this->assertSame('Judul Lama', $report->title, 'Judul lama tidak boleh tertimpa judul bawaan saat kolom judul dikosongkan.');
    }

    public function test_profil_mengapitalisasi_data_diri_dan_cukup_dengan_cv_dan_identitas(): void
    {
        $email = $this->student->email;
        $this->actingAs($this->student)->post(route('student.profile.update'), [
            'name' => 'Nur Aisyah',
            'nim' => 'mHs-001',
            'university_id' => $this->univ->id,
            'faculty' => 'Ilmu Komputer',
            'jurusan' => 'Sistem Informasi',
            'alamat' => 'Jl. Merdeka',
            'emergency_contact_name' => 'Budi',
            'phone' => '08123456789',
            'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
            'id_card' => UploadedFile::fake()->create('ktp.pdf', 10, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $user = $this->student->fresh();
        $profile = $user->studentProfile;
        $this->assertSame('NUR AISYAH', $user->name);
        $this->assertSame($email, $user->email);
        $this->assertSame('mHs-001', $profile->nim);
        $this->assertSame('ILMU KOMPUTER', $profile->faculty);
        $this->assertSame('SISTEM INFORMASI', $profile->major);
        $this->assertSame('JL. MERDEKA', $profile->address);
        $this->assertSame('BUDI', $profile->emergency_contact_name);
        $this->assertTrue($profile->hasCompletePersonalDocuments());

        $this->get(route('student.profile.edit'))->assertOk()
            ->assertDontSee('name="transkrip"', false);
    }

    public function test_mengganti_dokumen_profil_tidak_menghapus_berkas_yang_masih_dipakai_pengajuan(): void
    {
        $oldCv = 'documents/student-profiles/cv-lama.pdf';
        $oldTranscript = 'documents/student-profiles/transkrip-lama.pdf';
        Storage::disk('local')->put($oldCv, 'cv lama');
        Storage::disk('local')->put($oldTranscript, 'transkrip lama');
        $this->student->studentProfile->update(['cv_path' => $oldCv, 'transcript_path' => $oldTranscript]);

        // Pengajuan yang sudah aktif tetap menunjuk CV lama; transkrip historis tetap tersimpan di profil.
        $placement = $this->placement('active');
        $placement->application->update(['cv_path' => $oldCv]);

        $this->actingAs($this->student)->post(route('student.profile.update'), [
            'name' => $this->student->name,
            'nim' => '1',
            'university_id' => $this->univ->id,
            'jurusan' => 'TI',
            'phone' => '08123456789',
            'cv' => UploadedFile::fake()->create('cv-baru.pdf', 100, 'application/pdf'),
            'transkrip' => UploadedFile::fake()->create('transkrip-baru.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $profile = $this->student->studentProfile->fresh();
        $this->assertNotSame($oldCv, $profile->cv_path);
        Storage::disk('local')->assertExists($profile->cv_path);
        Storage::disk('local')->assertExists($oldCv);
        Storage::disk('local')->assertExists($oldTranscript);
        $this->assertSame($oldTranscript, $profile->transcript_path);
        $this->assertSame($oldCv, $placement->application->fresh()->cv_path);
    }

    public function test_dashboard_tidak_menawarkan_unduh_sertifikat_sebelum_diterbitkan(): void
    {
        $placement = $this->placement('completed');
        Logbook::create(['placement_id' => $placement->id, 'date' => Carbon::now()->subDays(3)->toDateString(), 'activity' => 'Kegiatan harian magang.', 'status' => 'approved']);
        FinalReport::create(['placement_id' => $placement->id, 'title' => 'Laporan', 'file_path' => 'final_reports/a.pdf', 'final_report_path' => 'final_reports/a.pdf', 'status' => 'approved']);
        Evaluation::create([
            'placement_id' => $placement->id,
            'nilai_disiplin' => 85,
            'nilai_kinerja' => 85,
            'nilai_laporan' => 85,
            'final_score' => 85,
            'grade' => 'A',
        ]);

        $this->assertSame([], $placement->application->fresh()->certificateBlockers());

        $this->actingAs($this->student)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Magang Anda telah selesai.')
            ->assertSee('Sertifikat magang belum diterbitkan oleh Admin Dinas.')
            ->assertDontSee('E-Sertifikat resmi siap diunduh.');

        Certificate::create([
            'placement_id' => $placement->id,
            'certificate_number' => 'SERT/900/UJI/2026',
            'file_path' => 'certificates/uji.pdf',
            'issued_at' => Carbon::now()->toDateString(),
            'approval_status' => 'approved',
        ]);

        $this->actingAs($this->student)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('E-Sertifikat resmi siap diunduh.');
    }
}
