<?php

namespace Tests\Feature\Settings;

use App\Enums\ApplicationStatus;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Evaluation;
use App\Models\FinalReport;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\EvaluationPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DplSwitchTest extends TestCase
{
    use RefreshDatabase;

    private University $university;

    private User $superAdmin;

    private User $dosen;

    private Application $application;

    private Placement $placement;

    protected function setUp(): void
    {
        parent::setUp();

        $this->university = University::create([
            'name' => 'Universitas Contoh Nusantara',
            'code' => 'UCN',
            'evaluation_scheme' => 'dual_evaluation',
            'weight_mentor' => 40,
            'weight_lecturer' => 60,
            'require_dpl' => true,
        ]);

        $agency = AgencyProfile::create(['agency_name' => 'Dinas Contoh', 'quota' => 10]);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Contoh', 'quota' => 5]);

        $this->superAdmin = User::factory()->create(['role' => 'super_admin']);
        $mentor = User::factory()->create(['role' => 'mentor', 'agency_profile_id' => $agency->id]);
        $this->dosen = User::factory()->create(['role' => 'dosen', 'university_id' => $this->university->id]);
        $student = User::factory()->create(['role' => 'mahasiswa', 'university_id' => $this->university->id]);
        $student->studentProfile()->create([
            'nim' => '000111222',
            'universitas' => $this->university->name,
            'jurusan' => 'Informatika',
            'phone' => '080000000000',
        ]);

        $this->application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => ApplicationStatus::ACTIVE,
            'start_date' => Carbon::now()->subMonths(2)->toDateString(),
            'end_date' => Carbon::now()->subDay()->toDateString(),
        ]);

        $this->placement = Placement::create([
            'application_id' => $this->application->id,
            'mentor_id' => $mentor->id,
            'academic_advisor_id' => $this->dosen->id,
        ]);
    }

    private function setDpl(bool $value): void
    {
        app(SystemSettings::class)->save(['alur.dpl_menilai' => $value], $this->superAdmin);
    }

    private function mentorOnlyEvaluation(array $extra = []): Evaluation
    {
        return Evaluation::create(array_merge([
            'placement_id' => $this->placement->id,
            'nilai_pembimbing' => 80,
            'nilai_disiplin' => 80,
            'nilai_kinerja' => 80,
            'nilai_laporan' => 80,
        ], $extra));
    }

    public function test_bawaan_mengikuti_kebijakan_kampus_persis(): void
    {
        $policy = EvaluationPolicy::for($this->university);

        $this->assertSame('dual_evaluation', $policy->scheme);
        $this->assertSame(40, $policy->weightMentor);
        $this->assertSame(60, $policy->weightLecturer);
        $this->assertTrue($policy->requiresAdvisor);
        $this->assertSame('kampus', $policy->source);
        $this->assertFalse($policy->isMentorOnly());

        $none = EvaluationPolicy::for(null);
        $this->assertSame(['mentor_only', 100, 0, true], [$none->scheme, $none->weightMentor, $none->weightLecturer, $none->requiresAdvisor]);

        $this->mentorOnlyEvaluation();
        $this->assertContains('Nilai evaluasi akademik dari Pembimbing (kampus) belum lengkap.', $this->blockerTexts());
    }

    public function test_dpl_dimatikan_peserta_kampus_wajib_dpl_bisa_lulus_dengan_nilai_mentor(): void
    {
        $this->setDpl(false);

        $policy = EvaluationPolicy::for($this->university);
        $this->assertSame(['mentor_only', 100, 0, false, 'global'], [$policy->scheme, $policy->weightMentor, $policy->weightLecturer, $policy->requiresAdvisor, $policy->source]);

        $this->mentorOnlyEvaluation();
        FinalReport::create([
            'placement_id' => $this->placement->id,
            'title' => 'Laporan Akhir',
            'file_path' => 'documents/final_reports/contoh.pdf',
            'status' => 'approved',
        ]);
        $this->placement->logbooks()->create(['date' => today(), 'activity' => 'Kegiatan', 'status' => 'approved']);

        $this->assertFalse($this->application->fresh()->requiresAdvisor());
        foreach ($this->blockerTexts() as $text) {
            $this->assertStringNotContainsString('Pembimbing (kampus)', $text);
        }
        $this->assertTrue($this->placement->fresh()->syncCompletionStatus());
        $this->assertSame(ApplicationStatus::COMPLETED, $this->application->fresh()->status);
    }

    public function test_dpl_dimatikan_nilai_final_lama_tidak_berubah(): void
    {
        $evaluation = $this->mentorOnlyEvaluation(['nilai_dosen' => 90, 'final_score' => 86.5]);

        $this->setDpl(false);

        $this->assertSame(86.5, Evaluation::find($evaluation->id)->nilai_akhir);
        $this->assertEquals(86.5, $evaluation->fresh()->final_score);
    }

    public function test_dpl_dimatikan_dosen_tidak_bisa_menyimpan_penilaian(): void
    {
        $this->setDpl(false);

        $this->actingAs($this->dosen)
            ->post(route('lecturer.evaluations.store', $this->placement->id), [
                'score_mastery' => 90, 'score_report' => 90, 'score_attitude' => 90,
            ])
            ->assertRedirect()
            ->assertSessionHas('error', 'Penilaian Pembimbing sedang tidak dipakai. Hubungi Super Admin.');

        $this->assertSame(0, Evaluation::where('placement_id', $this->placement->id)->count());
    }

    public function test_dpl_dimatikan_formulir_penilaian_dosen_tidak_dibuka(): void
    {
        $this->setDpl(false);

        $this->actingAs($this->dosen)
            ->get(route('lecturer.evaluations.create', $this->placement->id))
            ->assertRedirect(route('lecturer.students.show', $this->placement->id))
            ->assertSessionHas('error', 'Penilaian Pembimbing sedang tidak dipakai. Hubungi Super Admin.');
    }

    public function test_dpl_dimatikan_menu_nilai_dan_penugasan_disembunyikan(): void
    {
        $this->setDpl(false);

        $this->actingAs($this->dosen)
            ->get(route('lecturer.students.show', $this->placement->id))
            ->assertOk()
            ->assertDontSee(route('lecturer.evaluations.create', $this->placement->id))
            ->assertSee('Nilai Mentor Lapangan')
            ->assertSee('Logbook');

        $this->actingAs($this->superAdmin)
            ->get(route('admin.applications.show', $this->application->id))
            ->assertOk()
            ->assertDontSee('Plotting Pembimbing Kampus/Sekolah');

        $this->actingAs($this->application->user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('student.select_advisor'))
            ->assertDontSee(route('student.create_advisor'));

        $this->post(route('student.select_advisor'), ['academic_advisor_id' => $this->dosen->id])
            ->assertForbidden();
        $this->assertEquals($this->dosen->id, $this->placement->fresh()->academic_advisor_id);
    }

    public function test_formulir_kebijakan_kampus_tetap_menampilkan_nilai_mentah(): void
    {
        $this->setDpl(false);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.universities.edit', $this->university->id))
            ->assertOk()
            ->assertSee('value="dual_evaluation" x-model="scheme"', false)
            ->assertSee('weightMentor: 40', false)
            ->assertSee('weightLecturer: 60', false);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.universities.show', $this->university->id))
            ->assertOk()
            ->assertSee('Penilaian Pembimbing Kampus/Sekolah sedang dimatikan di Pengaturan Sistem; kebijakan di bawah berlaku lagi saat dinyalakan.')
            ->assertSee('Penilaian Kolaboratif Ganda');

        $this->university->refresh();
        $this->assertSame('dual_evaluation', $this->university->evaluation_scheme);
        $this->assertSame(60, $this->university->weight_lecturer);
        $this->assertTrue($this->university->require_dpl);
    }

    public function test_tinjau_simpan_menampilkan_dampak_dpl(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.system_settings.review'), [
                'kategori' => 'alur-peran',
                'settings' => ['alur.dpl_menilai' => '0'],
                'expected' => ['alur.dpl_menilai' => '1'],
            ])
            ->assertOk()
            ->assertSee('1 akun Pembimbing Kampus/Sekolah tidak lagi bisa memasukkan nilai; akunnya tidak dihapus.')
            ->assertSee('1 peserta yang menunggu nilai Pembimbing Kampus/Sekolah dinilai Mentor Lapangan saja, nilai akhir mengikuti nilai Mentor Lapangan.')
            ->assertSee('Nilai yang sudah final tidak dihitung ulang.');
    }

    public function test_dinyalakan_lagi_kebijakan_kampus_berlaku_kembali(): void
    {
        $this->mentorOnlyEvaluation();

        $this->setDpl(false);
        $this->assertTrue($this->placement->fresh()->evaluation->is_complete);
        $this->assertFalse(EvaluationPolicy::for($this->university)->requiresAdvisor);

        $this->setDpl(true);
        $policy = EvaluationPolicy::for($this->university);
        $this->assertSame(['dual_evaluation', 40, 60, true, 'kampus'], [$policy->scheme, $policy->weightMentor, $policy->weightLecturer, $policy->requiresAdvisor, $policy->source]);
        $this->assertFalse($this->placement->fresh()->evaluation->is_complete);
        $this->assertTrue($this->application->fresh()->requiresAdvisor());
    }

    /** @return list<string> */
    private function blockerTexts(): array
    {
        return array_values($this->application->fresh()->certificateBlockers());
    }
}
