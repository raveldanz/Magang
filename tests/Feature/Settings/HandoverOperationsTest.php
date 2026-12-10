<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\User;
use App\Services\Maintenance\MaintenanceChecks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverOperationsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private AgencyProfile $agency;

    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
        $this->agency = AgencyProfile::create(['agency_name' => 'Dinas Uji', 'quota' => 10]);
        $this->unit = Unit::create(['agency_profile_id' => $this->agency->id, 'name' => 'Bidang Uji', 'quota' => 10]);
    }

    private function mentor(array $extra = []): User
    {
        return User::factory()->create(array_merge(['role' => 'mentor', 'agency_profile_id' => $this->agency->id, 'status' => 'active'], $extra));
    }

    private function placement(User $mentor, string $status, string $name = 'Peserta'): Placement
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active', 'name' => $name]);
        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $this->unit->id,
            'status' => $status,
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
        ]);

        return Placement::create(['application_id' => $application->id, 'mentor_id' => $mentor->id, 'pembimbing_id' => $mentor->id]);
    }

    public function test_peserta_berjalan_dipindahkan_dan_riwayat_selesai_tetap(): void
    {
        $old = $this->mentor(['name' => 'Mentor Lama']);
        $new = $this->mentor(['name' => 'Mentor Baru']);
        $running = $this->placement($old, 'active');
        $accepted = $this->placement($old, 'accepted');
        $done = $this->placement($old, 'completed');

        $this->actingAs($this->superAdmin)
            ->get(route('admin.mentors.edit', $old->id))
            ->assertOk()
            ->assertSee('Pindahkan peserta ke mentor lain')
            ->assertSee('Mentor Baru');

        $this->post(route('admin.mentors.transfer_students', $old->id), ['target_mentor_id' => $new->id])
            ->assertSessionHas('success');

        $this->assertSame($new->id, $running->fresh()->mentor_id);
        $this->assertSame($new->id, $running->fresh()->pembimbing_id);
        $this->assertSame($new->id, $accepted->fresh()->mentor_id);
        $this->assertSame($old->id, $done->fresh()->mentor_id);
        $this->assertTrue(AuditLog::where('action', 'MENTOR_STUDENTS_TRANSFER')->exists());
    }

    public function test_mentor_tujuan_harus_aktif_dan_dari_instansi_yang_sama(): void
    {
        $old = $this->mentor();
        $running = $this->placement($old, 'active');
        $otherAgency = AgencyProfile::create(['agency_name' => 'Dinas Lain', 'quota' => 5]);
        $outsider = $this->mentor(['agency_profile_id' => $otherAgency->id]);
        $inactive = $this->mentor(['status' => 'inactive']);

        foreach ([$outsider, $inactive] as $target) {
            $this->actingAs($this->superAdmin)
                ->post(route('admin.mentors.transfer_students', $old->id), ['target_mentor_id' => $target->id])
                ->assertSessionHas('error');
        }

        $this->assertSame($old->id, $running->fresh()->mentor_id);
    }

    public function test_admin_dinas_lain_tidak_bisa_memindahkan_peserta(): void
    {
        $old = $this->mentor();
        $new = $this->mentor();
        $this->placement($old, 'active');
        $otherAgency = AgencyProfile::create(['agency_name' => 'Dinas Lain', 'quota' => 5]);
        $otherAdmin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $otherAgency->id, 'status' => 'active']);

        $this->actingAs($otherAdmin)
            ->post(route('admin.mentors.transfer_students', $old->id), ['target_mentor_id' => $new->id])
            ->assertForbidden();
    }

    public function test_peserta_dengan_mentor_nonaktif_muncul_di_perawatan(): void
    {
        $mentor = $this->mentor(['status' => 'inactive']);
        $this->placement($mentor, 'active');
        $this->placement($mentor, 'completed');

        $titles = implode(' | ', array_column(app(MaintenanceChecks::class)->items(), 'title'));

        $this->assertStringContainsString('1 peserta berjalan dibimbing akun yang sudah nonaktif', $titles);
    }

    public function test_rekap_peserta_csv_sesuai_cakupan_instansi(): void
    {
        $mentor = $this->mentor(['name' => 'Mentor Rekap']);
        $this->placement($mentor, 'active', 'Peserta Dinas Uji');

        $otherAgency = AgencyProfile::create(['agency_name' => 'Dinas Lain', 'quota' => 5]);
        $otherUnit = Unit::create(['agency_profile_id' => $otherAgency->id, 'name' => 'Bidang Lain', 'quota' => 5]);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa', 'name' => 'Peserta Dinas Lain']);
        Application::create(['user_id' => $otherStudent->id, 'unit_id' => $otherUnit->id, 'status' => 'pending', 'start_date' => now()->toDateString(), 'end_date' => now()->addMonth()->toDateString()]);

        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $this->agency->id, 'status' => 'active']);

        $csv = $this->actingAs($admin)->get(route('admin.applications.export'))->assertOk()->streamedContent();
        $this->assertStringContainsString('Nama Peserta', $csv);
        $this->assertStringContainsString('Peserta Dinas Uji', $csv);
        $this->assertStringContainsString('Mentor Rekap', $csv);
        $this->assertStringNotContainsString('Peserta Dinas Lain', $csv);

        $all = $this->actingAs($this->superAdmin)->get(route('admin.applications.export'))->streamedContent();
        $this->assertStringContainsString('Peserta Dinas Lain', $all);

        $filtered = $this->actingAs($this->superAdmin)->get(route('admin.applications.export', ['status' => 'pending']))->streamedContent();
        $this->assertStringContainsString('Peserta Dinas Lain', $filtered);
        $this->assertStringNotContainsString('Peserta Dinas Uji', $filtered);
    }
}
