<?php

namespace Tests\Feature\Settings;

use App\Enums\ApplicationStatus;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Evaluation;
use App\Models\FinalReport;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\AdvisorWaiver;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdvisorWaiverTest extends TestCase
{
    use RefreshDatabase;

    private AgencyProfile $agency;

    private User $superAdmin;

    private Application $application;

    private Placement $placement;

    protected function setUp(): void
    {
        parent::setUp();

        $university = University::create([
            'name' => 'Universitas Contoh Nusantara',
            'code' => 'UCN',
            'evaluation_scheme' => 'dual_evaluation',
            'weight_mentor' => 40,
            'weight_lecturer' => 60,
            'require_dpl' => true,
        ]);

        $this->agency = AgencyProfile::create(['agency_name' => 'Dinas Contoh', 'quota' => 10]);
        $unit = Unit::create(['agency_profile_id' => $this->agency->id, 'name' => 'Bidang Contoh', 'quota' => 5]);

        $this->superAdmin = User::factory()->create(['role' => 'super_admin']);
        $mentor = User::factory()->create(['role' => 'mentor', 'agency_profile_id' => $this->agency->id]);
        $dosen = User::factory()->create(['role' => 'dosen', 'university_id' => $university->id]);
        $student = User::factory()->create(['role' => 'mahasiswa', 'university_id' => $university->id]);
        $student->studentProfile()->create([
            'nim' => '000111222',
            'universitas' => $university->name,
            'jurusan' => 'Informatika',
            'phone' => '080000000000',
        ]);

        $this->application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => ApplicationStatus::ACTIVE,
            'start_date' => Carbon::now()->subMonths(3)->toDateString(),
            'end_date' => Carbon::now()->subDays(20)->toDateString(),
        ]);

        $this->placement = Placement::create([
            'application_id' => $this->application->id,
            'mentor_id' => $mentor->id,
            'academic_advisor_id' => $dosen->id,
        ]);
    }

    private function enable(int $days = 14): void
    {
        app(SystemSettings::class)->save([
            'alur.tanpa_dpl.aktif' => true,
            'alur.tanpa_dpl.tenggat_hari' => $days,
        ], $this->superAdmin);
    }

    private function completeMentorSide(): void
    {
        Evaluation::create([
            'placement_id' => $this->placement->id,
            'nilai_disiplin' => 80,
            'nilai_kinerja' => 80,
            'nilai_laporan' => 80,
        ]);
        FinalReport::create([
            'placement_id' => $this->placement->id,
            'title' => 'Laporan Akhir',
            'file_path' => 'documents/final_reports/contoh.pdf',
            'status' => 'approved',
        ]);
        $this->placement->logbooks()->create(['date' => today(), 'activity' => 'Kegiatan', 'status' => 'approved']);
    }

    private function eligible(): bool
    {
        return app(AdvisorWaiver::class)->eligible($this->placement->fresh(), now());
    }

    private function waive(User $by, string $reason = 'DPL tidak memberi nilai sampai tenggat.')
    {
        return $this->actingAs($by)->post(route('admin.placements.advisor_waiver', $this->placement->id), ['reason' => $reason]);
    }

    public function test_bawaan_mati_tombol_tidak_muncul(): void
    {
        $this->assertFalse($this->eligible());

        $this->actingAs($this->superAdmin)
            ->get(route('admin.applications.show', $this->application->id))
            ->assertOk()
            ->assertDontSee('Nilai Pembimbing Kampus/Sekolah belum masuk');

        $this->waive($this->superAdmin)->assertSessionHas('error', 'Penempatan ini belum memenuhi syarat dinilai tanpa Pembimbing Kampus/Sekolah.');
        $this->assertNull($this->placement->fresh()->advisor_waived_at);
    }

    public function test_sebelum_tenggat_tidak_memenuhi_syarat(): void
    {
        $this->enable(30);
        $this->assertFalse($this->eligible());

        $this->enable(14);
        $this->assertTrue($this->eligible());

        $this->actingAs($this->superAdmin)
            ->get(route('admin.applications.show', $this->application->id))
            ->assertOk()
            ->assertSee('Nilai Pembimbing Kampus/Sekolah belum masuk')
            ->assertDontSee('DPL');
    }

    public function test_halaman_pengaturan_dan_kebijakan_kampus_tanpa_istilah_dpl(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('admin.system_settings.show', ['category' => 'alur-peran']))
            ->assertOk()
            ->assertSee('Pembimbing Kampus/Sekolah ikut menilai')
            ->assertDontSee('DPL');

        $this->actingAs($this->superAdmin)
            ->get(route('admin.system_settings.show', ['category' => 'komunikasi']))
            ->assertOk()
            ->assertDontSee('DPL');
    }

    public function test_super_admin_menandai_tanpa_dpl_lalu_peserta_lulus_dengan_nilai_mentor(): void
    {
        $this->enable();
        $this->completeMentorSide();

        $this->assertFalse($this->placement->fresh()->syncCompletionStatus());

        $this->waive($this->superAdmin)->assertSessionHasNoErrors();

        $placement = $this->placement->fresh();
        $this->assertNotNull($placement->advisor_waived_at);
        $this->assertSame($this->superAdmin->id, (int) $placement->advisor_waived_by);
        $this->assertSame(ApplicationStatus::COMPLETED, $this->application->fresh()->status);
        $this->assertFalse($this->eligible());

        $application = $this->application->fresh();
        $this->assertSame([], $application->certificateBlockers());
        $this->assertEquals(80.0, (float) $placement->evaluation->fresh()->nilai_akhir);
    }

    public function test_admin_dinas_instansi_sendiri_bisa_admin_dinas_lain_tidak(): void
    {
        $this->enable();

        $other = AgencyProfile::create(['agency_name' => 'Dinas Lain', 'quota' => 5]);
        $adminOther = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $other->id]);
        $adminOwn = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $this->agency->id]);

        $this->waive($adminOther)->assertForbidden();
        $this->assertNull($this->placement->fresh()->advisor_waived_at);

        $this->waive($adminOwn)->assertSessionHasNoErrors();
        $this->assertNotNull($this->placement->fresh()->advisor_waived_at);
    }

    public function test_admin_unit_lain_di_instansi_yang_sama_tidak_bisa(): void
    {
        $this->enable();

        $otherUnit = Unit::create(['agency_profile_id' => $this->agency->id, 'name' => 'Bidang Lain', 'quota' => 5]);
        $adminOtherUnit = User::factory()->create([
            'role' => 'admin',
            'agency_profile_id' => $this->agency->id,
            'unit_id' => $otherUnit->id,
        ]);

        $this->waive($adminOtherUnit)->assertForbidden();
        $this->assertNull($this->placement->fresh()->advisor_waived_at);

        $adminOwnUnit = User::factory()->create([
            'role' => 'admin',
            'agency_profile_id' => $this->agency->id,
            'unit_id' => $this->application->unit_id,
        ]);

        $this->waive($adminOwnUnit)->assertSessionHasNoErrors();
        $this->assertNotNull($this->placement->fresh()->advisor_waived_at);
    }

    public function test_alasan_wajib_minimal_10_huruf(): void
    {
        $this->enable();

        $this->waive($this->superAdmin, 'singkat')->assertSessionHasErrors('reason');
        $this->waive($this->superAdmin, '')->assertSessionHasErrors('reason');
        $this->assertNull($this->placement->fresh()->advisor_waived_at);
    }

    public function test_tercatat_di_audit(): void
    {
        $this->enable();

        $this->waive($this->superAdmin, 'DPL tidak memberi nilai sampai tenggat.');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ADVISOR_WAIVED',
            'target_type' => 'Placement',
            'target_id' => $this->placement->id,
        ]);
        $this->assertSame('DPL tidak memberi nilai sampai tenggat.', $this->placement->fresh()->advisor_waived_reason);
    }

    public function test_pengajuan_tidak_aktif_tidak_memenuhi_syarat(): void
    {
        $this->enable();
        $this->application->update(['status' => ApplicationStatus::RESIGNED]);

        $this->assertFalse($this->eligible());
    }

    public function test_kiriman_kedua_ditolak_dan_audit_tidak_ganda(): void
    {
        $this->enable();

        $this->waive($this->superAdmin)->assertSessionHasNoErrors();
        $this->waive($this->superAdmin, 'Alasan kedua yang berbeda isinya.')
            ->assertSessionHas('error', 'Penempatan ini belum memenuhi syarat dinilai tanpa Pembimbing Kampus/Sekolah.');

        $this->assertSame(1, AuditLog::where('action', 'ADVISOR_WAIVED')->count());
        $this->assertSame('DPL tidak memberi nilai sampai tenggat.', $this->placement->fresh()->advisor_waived_reason);
    }

    public function test_admin_dinas_lain_tidak_melihat_kartu(): void
    {
        $this->enable();
        $other = AgencyProfile::create(['agency_name' => 'Dinas Lain', 'quota' => 5]);
        $adminOther = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $other->id]);

        $response = $this->actingAs($adminOther)->get(route('admin.applications.show', $this->application->id));

        $response->assertDontSee('Nilai Pembimbing Kampus/Sekolah belum masuk');
    }

    public function test_tanpa_pengecualian_nilai_tetap_kebijakan_kampus(): void
    {
        $this->completeMentorSide();

        $evaluation = Evaluation::where('placement_id', $this->placement->id)->first();
        $university = University::first();

        $this->assertFalse((bool) $evaluation->useUniversity($university, $this->placement->fresh())->is_complete);
        $this->assertFalse($this->placement->fresh()->syncCompletionStatus());
    }

    public function test_hub_kampus_dan_urutan_prioritas_mengikuti_pengecualian(): void
    {
        $this->enable();
        $this->completeMentorSide();
        $this->placement->forceFill(['advisor_waived_at' => now()])->save();

        $placement = $this->placement->fresh();
        $evaluation = Evaluation::where('placement_id', $placement->id)->first();

        // Jalur hub/ekspor kampus menetapkan universitas langsung; penanda tanpa DPL tetap terbaca.
        $scoped = $evaluation->useUniversity(University::first(), $placement);
        $this->assertTrue((bool) $scoped->is_complete);
        $this->assertEquals(80.0, (float) $scoped->nilai_akhir);

        // Urutan SQL: siap diluluskan (tingkat 2), sama dengan hitungan PHP.
        $tier = Application::query()
            ->whereKey($this->application->id)
            ->selectRaw(Application::actionPrioritySql().' AS tier')
            ->value('tier');
        $this->assertSame(2, (int) $tier);
    }
}
