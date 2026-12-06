<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\DocumentSnapshot;
use App\Models\InternshipGroup;
use App\Models\Logbook;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\AdvisorApprovalService;
use App\Services\Settings\SystemSettings;
use App\Support\ApplicationApprovalPolicy;
use App\Support\RoleWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

class RoleWorkflowSettingsTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    public function test_disabled_institution_portal_keeps_account_and_routes_pending_approvals_to_super_admin(): void
    {
        $institution = University::create(['name' => 'Kampus Uji']);
        $campusAdmin = User::factory()->create(['role' => 'universitas', 'university_id' => $institution->id]);
        $advisor = User::factory()->create(['role' => 'dosen', 'university_id' => $institution->id, 'status' => 'pending']);
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $this->save([RoleWorkflow::INSTITUTION_ADMIN => false], $superAdmin);
        $this->actingAs($campusAdmin)->get(route('university.dashboard'))
            ->assertOk()->assertSee('Portal Admin Kampus/Sekolah sedang dinonaktifkan');
        $this->post(route('university.lecturers.approve', $advisor->id))->assertForbidden();
        $this->get(route('profile.edit'))->assertOk();
        $this->assertFalse($campusAdmin->fresh()->isInactive());

        $service = app(AdvisorApprovalService::class);
        $this->assertTrue($service->pendingWithoutInstitutionAdmin()->whereKey($advisor->id)->exists());
        $this->assertTrue($service->canApprove($superAdmin, $advisor));
    }

    public function test_advisor_auto_activation_is_limited_to_verified_active_institutions(): void
    {
        $institution = University::create(['name' => 'Kampus Uji Terverifikasi', 'status' => 'active', 'is_verified' => true]);
        $this->save([RoleWorkflow::ADVISOR_APPROVAL => false]);

        $fields = ['register_as' => 'advisor', 'name' => 'Guru Contoh', 'password' => 'RahasiaGuru123', 'password_confirmation' => 'RahasiaGuru123'];
        $this->post('/register', $fields + ['email' => 'guru.aktif@example.test', 'university' => $institution->name])
            ->assertRedirect(route('dashboard'));
        auth()->logout();
        $this->post('/register', $fields + ['email' => 'guru.baru@example.test', 'university' => 'SMK Uji Belum Terverifikasi'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'guru.aktif@example.test', 'status' => 'active']);
        $this->assertDatabaseHas('users', ['email' => 'guru.baru@example.test', 'status' => 'pending']);
    }

    public function test_approval_modes_keep_legacy_queue_and_delegate_only_the_second_stage_in_scope(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Pengujian']);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang A', 'quota' => 10]);
        $otherUnit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang B', 'quota' => 10]);
        $staff = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id, 'unit_id' => $unit->id, 'status' => 'active']);
        $pending = $this->application($unit, 'pending');
        $waiting = $this->application($unit, 'waiting_approval');
        $otherWaiting = $this->application($otherUnit, 'waiting_approval');
        $referrer = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id, 'status' => 'active']);
        $waiting->update(['approval_referred_by' => $referrer->id]);
        $otherWaiting->update(['approval_referred_by' => $referrer->id]);
        $this->save([ApplicationApprovalPolicy::MODE => 'tunggal']);
        $this->actingAs($staff)->put(route('admin.applications.updateStatus', $pending->id), ['status' => 'accepted'])->assertRedirect();
        $this->assertSame('accepted', $pending->fresh()->statusValue());
        $this->put(route('admin.applications.updateStatus', $waiting->id), ['status' => 'accepted'])->assertSessionHas('error');
        $this->assertSame('waiting_approval', $waiting->fresh()->statusValue());

        $this->save([ApplicationApprovalPolicy::MODE => 'delegasi', ApplicationApprovalPolicy::DELEGATE => $staff->id]);
        $this->put(route('admin.applications.updateStatus', $otherWaiting->id), ['status' => 'accepted'])->assertForbidden();
        $this->put(route('admin.applications.updateStatus', $waiting->id), ['status' => 'accepted'])->assertRedirect();
        $this->assertSame('accepted', $waiting->fresh()->statusValue());

        $selfReferred = $this->application($unit, 'pending');
        $this->put(route('admin.applications.updateStatus', $selfReferred->id), ['status' => 'accepted'])->assertRedirect();
        $this->assertSame('waiting_approval', $selfReferred->fresh()->statusValue());
        $this->assertEquals($staff->id, $selfReferred->fresh()->approval_referred_by);
        $this->put(route('admin.applications.updateStatus', $selfReferred->id), ['status' => 'accepted'])->assertSessionHas('error');
    }

    public function test_logbook_timeout_approves_only_overdue_field_reviews_and_is_idempotent(): void
    {
        $placement = $this->makeCompletedPlacement();
        $placement->application->update(['status' => 'active']);
        $rows = [];
        foreach ([['pending', 'pending', 8], ['pending', 'rejected', 8], ['rejected', 'pending', 8], ['pending', 'pending', 2]] as [$field, $lecturer, $age]) {
            $rows[] = Logbook::create([
                'placement_id' => $placement->id, 'date' => today(), 'activity' => 'Kegiatan',
                'status' => $field, 'lecturer_status' => $lecturer, 'updated_at' => now()->subDays($age),
            ]);
        }

        $this->artisan('logbooks:approve-overdue')->assertSuccessful();
        $this->assertSame('pending', $rows[0]->fresh()->status);
        $this->save([RoleWorkflow::LOGBOOK_AUTO_APPROVE => true]);
        $this->artisan('logbooks:approve-overdue')->assertSuccessful();
        $this->artisan('logbooks:approve-overdue')->assertSuccessful();
        $this->assertSame('approved', $rows[0]->fresh()->status);
        $this->assertSame('pending', $rows[0]->fresh()->lecturer_status);
        $this->assertSame('pending', $rows[1]->fresh()->status);
        $this->assertSame('rejected', $rows[2]->fresh()->status);
        $this->assertSame('pending', $rows[3]->fresh()->status);
        $this->assertSame(1, AuditLog::where('action', 'LOGBOOK_FIELD_AUTO_APPROVE')->count());
    }

    public function test_group_and_bulk_routes_apply_single_stage_without_releasing_historical_waiting_rows(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Alur Kelompok']);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Alur', 'quota' => 10]);
        $staff = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id, 'status' => 'active']);
        $leader = $this->application($unit, 'pending');
        $member = $this->application($unit, 'pending');
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(), 'name' => 'Tim Uji Alur', 'leader_user_id' => $leader->user_id,
            'unit_id' => $unit->id, 'status' => 'pending', 'start_date' => $leader->start_date, 'end_date' => $leader->end_date,
        ]);
        $leader->update(['group_id' => $group->id, 'role_in_group' => 'leader']);
        $member->update(['group_id' => $group->id, 'role_in_group' => 'member']);
        $new = $this->application($unit, 'pending');
        $waiting = $this->application($unit, 'waiting_approval');
        $this->save([ApplicationApprovalPolicy::MODE => 'tunggal']);

        $this->actingAs($staff)->put(route('admin.groups.update_status', $group->id), ['status' => 'accepted'])->assertRedirect();
        $this->assertSame('accepted', $leader->fresh()->statusValue());
        $this->assertSame('accepted', $member->fresh()->statusValue());
        $this->post(route('admin.applications.bulk_update'), ['bulk_action' => 'accepted', 'application_ids' => [$new->id, $waiting->id]])->assertRedirect();
        $this->assertSame('accepted', $new->fresh()->statusValue());
        $this->assertSame('waiting_approval', $waiting->fresh()->statusValue());
    }

    public function test_auto_issuance_preserves_waiting_certificates_and_can_publish_new_eligible_ones(): void
    {
        $placement = $this->makeCompletedPlacement();
        $placement->certificate()->delete();
        $existing = $this->makeCompletedPlacement(sequence: 2);
        $existing->certificate()->update(['approval_status' => 'waiting_approval']);
        $this->artisan('certificates:issue-eligible')->assertSuccessful();
        $this->assertFalse($placement->certificate()->exists());
        $this->save([RoleWorkflow::CERTIFICATE_AUTO_ISSUE => true, RoleWorkflow::CERTIFICATE_APPROVAL => false]);

        $this->artisan('certificates:issue-eligible')->assertSuccessful();
        $this->artisan('certificates:issue-eligible')->assertSuccessful();
        $this->assertSame('approved', $placement->certificate()->sole()->approval_status);
        $this->assertSame('waiting_approval', $existing->certificate()->sole()->approval_status);
        $this->assertSame(2, Certificate::count());
        $this->assertTrue(DocumentSnapshot::where('documentable_type', $placement::class)
            ->where('documentable_id', $placement->id)->where('kind', 'sertifikat')->exists());
        $this->get(route('verify.certificate', $placement->fresh()->certificate_hash))->assertOk()->assertSee('tercatat sah');
    }

    private function application(Unit $unit, string $status): Application
    {
        return Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id,
            'unit_id' => $unit->id, 'status' => $status, 'start_date' => now()->addWeek(), 'end_date' => now()->addMonth(),
        ]);
    }

    private function save(array $changes, ?User $admin = null): void
    {
        app(SystemSettings::class)->save($changes, $admin ?? User::factory()->create(['role' => 'super_admin']));
    }
}
