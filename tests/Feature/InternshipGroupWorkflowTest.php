<?php

namespace Tests\Feature;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\InternshipGroup;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InternshipGroupWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $leader;

    private User $member;

    private User $admin;

    private User $mentor;

    private Unit $unit;

    private University $university;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');

        $this->university = University::create([
            'name' => 'Universitas Surabaya',
            'acronym' => 'UBAYA',
            'address' => 'Jl. Ngagel Jaya',
            'is_verified' => true,
        ]);

        $agency = AgencyProfile::create([
            'agency_name' => 'Dinas Perpustakaan dan Kearsipan Kota Surabaya',
            'acronym' => 'DISPUSIP',
            'address' => 'Jl. Rungkut Asri',
        ]);

        $this->unit = Unit::create([
            'name' => 'Bidang Pengelolaan Perpustakaan',
            'agency_profile_id' => $agency->id,
            'quota' => 10,
        ]);

        $this->leader = User::factory()->create([
            'role' => 'mahasiswa',
            'university_id' => $this->university->id,
            'university' => $this->university->name,
        ]);
        StudentProfile::create([
            'user_id' => $this->leader->id,
            'nim' => '11001',
            'universitas' => $this->university->name,
            'jurusan' => 'Sistem Informasi',
            'phone' => '08123456789',
            'cv_path' => 'documents/student-profiles/cv-leader.pdf',
            'transcript_path' => 'documents/student-profiles/transcript-leader.pdf',
            'id_card_path' => 'documents/student-profiles/ktm-leader.pdf',
        ]);

        $this->member = User::factory()->create([
            'role' => 'mahasiswa',
            'university_id' => $this->university->id,
            'university' => $this->university->name,
        ]);
        StudentProfile::create([
            'user_id' => $this->member->id,
            'nim' => '11002',
            'universitas' => $this->university->name,
            'jurusan' => 'Sistem Informasi',
            'phone' => '08123456780',
            'cv_path' => 'documents/student-profiles/cv-member.pdf',
            'transcript_path' => 'documents/student-profiles/transcript-member.pdf',
            'id_card_path' => 'documents/student-profiles/ktm-member.pdf',
        ]);

        $this->mentor = User::factory()->create([
            'role' => 'mentor',
            'unit_id' => $this->unit->id,
            'agency_profile_id' => $agency->id,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'agency_profile_id' => $agency->id,
        ]);
    }

    public function test_student_can_view_group_registration_interface(): void
    {
        $response = $this->actingAs($this->leader)->get(route('student.application.create'));

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Individu');
        $response->assertSee('Pendaftaran Kelompok');
        $response->assertSee('Buat Kelompok Baru');
        $response->assertSee('Gabung ke Kelompok Rekan');
    }

    public function test_leader_can_create_group_and_member_can_join_via_code(): void
    {
        // 1. Leader membuat kelompok
        $response = $this->actingAs($this->leader)->post(route('student.group.create'), [
            'name' => 'Tim Riset Digital',
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(65)->toDateString(),
        ]);

        $response->assertRedirect(route('student.application.create'));
        $this->assertDatabaseHas('internship_groups', [
            'name' => 'Tim Riset Digital',
            'leader_user_id' => $this->leader->id,
            'status' => 'draft',
        ]);

        $group = InternshipGroup::where('leader_user_id', $this->leader->id)->first();
        $this->assertNotNull($group->code);

        // Leader memiliki draft application
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->leader->id,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'draft',
        ]);

        // 2. Member bergabung menggunakan kode
        $joinResponse = $this->actingAs($this->member)->post(route('student.group.join'), [
            'group_code' => $group->code,
        ]);

        $joinResponse->assertRedirect(route('student.application.create'));
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->member->id,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'draft',
        ]);

        $this->assertEquals(2, $group->applications()->count());
    }

    public function test_leader_can_submit_group_application_with_proposal(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Kearsipan MBKM',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(65)->toDateString(),
            'status' => 'draft',
        ]);

        Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'draft',
        ]);

        Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'draft',
        ]);

        $file = UploadedFile::fake()->create('proposal_kelompok.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->leader)->post(route('student.group.submit'), [
            'surat_pengantar' => $file,
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('student.application.create'));

        $group->refresh();
        $this->assertEquals('pending', $group->status);
        $this->assertNotNull($group->proposal_letter_path);
        foreach ($group->applications()->with('documents')->get() as $member) {
            $cover = $member->documents->firstWhere('document_type', 'Surat Pengantar');
            $proposal = $member->documents->firstWhere('document_type', 'Proposal Kampus');
            $this->assertSame($group->proposal_letter_path, $cover->file_path);
            $this->assertNotSame($cover->file_path, $proposal->file_path);
            $this->actingAs($this->admin)->get(route('documents.application', $proposal))->assertOk();
        }

        // Seluruh anggota kelompok berstatus pending
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->leader->id,
            'status' => 'pending',
            'group_id' => $group->id,
        ]);
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->member->id,
            'status' => 'pending',
            'group_id' => $group->id,
        ]);

        // Admin dapat melihat dan mengunduh proposal kelompok
        $viewProposalResponse = $this->actingAs($this->admin)->get(route('documents.group.proposal', $group->id));
        $viewProposalResponse->assertOk();

        $downloadProposalResponse = $this->actingAs($this->admin)->get(route('documents.group.proposal.download', $group->id));
        $downloadProposalResponse->assertOk();
    }

    public function test_admin_accepts_group_application_and_syncs_all_members(): void
    {
        $supervisor = User::factory()->create([
            'role' => 'supervisor',
            'agency_profile_id' => $this->admin->agency_profile_id,
        ]);

        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Pengolahan',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(65)->toDateString(),
            'status' => 'pending',
            'letter_token' => 'GRPTOKEN12345',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
            'letter_token' => 'LEADERTOKEN123',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
            'letter_token' => 'MEMBERTOKEN123',
        ]);

        // 1. Admin Dinas staf memverifikasi berkas dan mengajukan ACC ke Atasan (Double ACC)
        $adminResponse = $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $leaderApp->id), [
            'status' => 'accepted',
            'mentor_id' => $this->mentor->id,
            'letter_number' => '500.12.1/045/DISPUSIP/2026',
        ]);

        $adminResponse->assertRedirect();

        $group->refresh();
        $leaderApp->refresh();
        $memberApp->refresh();

        // Status tersinkronisasi menjadi waiting_approval untuk seluruh anggota kelompok
        $this->assertEquals('waiting_approval', $group->status);
        $this->assertEquals('waiting_approval', $leaderApp->statusValue());
        $this->assertEquals('waiting_approval', $memberApp->statusValue());

        // 2. Supervisor / Atasan mengesahkan (ACC) pengajuan kelompok
        $supervisorResponse = $this->actingAs($supervisor)->post(route('supervisor.applications.approve', $leaderApp->id));
        $supervisorResponse->assertRedirect();

        $group->refresh();
        $leaderApp->refresh();
        $memberApp->refresh();

        $this->assertEquals('accepted', $group->status);
        $this->assertEquals('accepted', $leaderApp->statusValue());
        $this->assertEquals('accepted', $memberApp->statusValue());

        // Placement dibuat untuk masing-masing mahasiswa
        $this->assertDatabaseHas('placements', [
            'application_id' => $leaderApp->id,
        ]);
        $this->assertDatabaseHas('placements', [
            'application_id' => $memberApp->id,
        ]);
    }

    public function test_group_acceptance_letter_renders_all_members(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Layanan Kearsipan',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'accepted',
            'letter_number' => '500.12.1/100/DISPUSIP/2026',
            'letter_token' => 'TOKENRESMI1234567890123456789012',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'accepted',
            'letter_token' => 'TOKENRESMI_LEADER_1234567890123',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'accepted',
            'letter_token' => 'TOKENRESMI_MEMBER_1234567890123',
        ]);

        // Leader mengunduh surat
        $response = $this->actingAs($this->leader)->get(route('student.application.letter', $leaderApp->id));
        $response->assertStatus(200);
        $response->assertSee($this->leader->name);
        $response->assertSee($this->member->name);
        $response->assertSee('Ketua');
        $response->assertSee('Anggota');

        // Verifikasi publik via QR token
        $verifyResponse = $this->get(route('verify.letter', $group->letter_token));
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertSee('Kelompok Magang');
        $verifyResponse->assertSee($this->leader->name);
        $verifyResponse->assertSee($this->member->name);
    }

    public function test_admin_can_filter_applications_by_registration_type(): void
    {
        // Pendaftar individu
        $individualUser = User::factory()->create([
            'name' => 'Budi Pendaftar Individu',
            'role' => 'mahasiswa',
            'university_id' => $this->university->id,
        ]);
        StudentProfile::create([
            'user_id' => $individualUser->id,
            'nim' => 'INDIV001',
            'universitas' => $this->university->name,
            'jurusan' => 'Statistika',
            'phone' => '08123450001',
        ]);
        Application::create([
            'user_id' => $individualUser->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'pending',
            'group_id' => null,
            'role_in_group' => null,
        ]);

        // Pendaftar kelompok
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Filter Khusus',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'pending',
        ]);
        Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        // Filter group only
        $groupResponse = $this->actingAs($this->admin)->get(route('admin.applications.index', ['registration_type' => 'group']));
        $groupResponse->assertStatus(200);
        $groupResponse->assertSee('Tim Filter Khusus');
        $groupResponse->assertDontSee('Budi Pendaftar Individu');

        // Filter individual only
        $indivResponse = $this->actingAs($this->admin)->get(route('admin.applications.index', ['registration_type' => 'individual']));
        $indivResponse->assertStatus(200);
        $indivResponse->assertSee('Budi Pendaftar Individu');
        $indivResponse->assertDontSee('Tim Filter Khusus');
    }

    public function test_student_dashboard_displays_group_panel_when_enrolled_in_group(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Kolaborasi Digital',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'accepted',
        ]);

        Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($this->leader)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Kelompok Magang');
        $response->assertSee('Tim Kolaborasi Digital');
        $response->assertSee('Ketua Kelompok');
    }

    public function test_admin_show_displays_group_panel_and_sibling_members(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Pengujian Admin',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.applications.show', $leaderApp->id));
        $response->assertStatus(200);
        $response->assertSee('Pengajuan Kelompok');
        $response->assertSee('Tim Pengujian Admin');
        $response->assertSee('Ketua');
        $response->assertSee($this->member->name);
    }

    public function test_mentor_and_lecturer_student_detail_display_group_badges(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Riset Unggulan',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'accepted',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'active',
        ]);

        $placement = Placement::create([
            'application_id' => $leaderApp->id,
            'mentor_id' => $this->mentor->id,
            'agency_profile_id' => $this->admin->agency_profile_id,
        ]);

        // Mentor student detail
        $mentorResponse = $this->actingAs($this->mentor)->get(route('mentor.students.show', $placement->id));
        $mentorResponse->assertStatus(200);
        $mentorResponse->assertSee('Tim Riset Unggulan');
        $mentorResponse->assertSee('Ketua');

        // Lecturer student detail
        $dosen = User::factory()->create([
            'role' => 'dosen',
            'university_id' => $this->university->id,
        ]);
        $placement->update(['academic_advisor_id' => $dosen->id]);

        $lecturerResponse = $this->actingAs($dosen)->get(route('lecturer.students.show', $placement->id));
        $lecturerResponse->assertStatus(200);
        $lecturerResponse->assertSee('Tim Riset Unggulan');
        $lecturerResponse->assertSee('Ketua');
    }

    public function test_admin_bulk_reject_syncs_rejection_to_all_group_members(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Bulk Test',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.applications.bulk_update'), [
            'bulk_action' => 'rejected',
            'application_ids' => [$leaderApp->id],
            'bulk_rejection_note' => 'Kuota unit bidang telah terisi penuh.',
        ]);

        $response->assertRedirect();

        $this->assertEquals('rejected', $group->fresh()->status);
        $this->assertEquals('rejected', $leaderApp->fresh()->statusValue());
        $this->assertEquals('rejected', $memberApp->fresh()->statusValue());
        $this->assertStringContainsString('Kuota unit bidang telah terisi penuh', (string) $leaderApp->fresh()->rejection_note);
        $this->assertStringContainsString('Kuota unit bidang telah terisi penuh', (string) $memberApp->fresh()->rejection_note);
    }

    public function test_supervisor_revise_group_application_syncs_pending_status_to_all_members(): void
    {
        $supervisor = User::factory()->create([
            'role' => 'supervisor',
            'agency_profile_id' => $this->admin->agency_profile_id,
        ]);

        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Revisi Atasan',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'waiting_approval',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'waiting_approval',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'waiting_approval',
        ]);

        $response = $this->actingAs($supervisor)->post(route('supervisor.applications.revise', $leaderApp->id), [
            'notes' => 'Harap sesuaikan proposal dan jadwal kegiatan magang.',
        ]);

        $response->assertRedirect(route('supervisor.applications.index'));

        $this->assertEquals('pending', $group->fresh()->status);
        $this->assertEquals('pending', $leaderApp->fresh()->statusValue());
        $this->assertEquals('pending', $memberApp->fresh()->statusValue());
        $this->assertStringContainsString('Harap sesuaikan proposal', (string) $leaderApp->fresh()->rejection_note);
        $this->assertStringContainsString('Harap sesuaikan proposal', (string) $memberApp->fresh()->rejection_note);
    }

    public function test_university_and_lecturer_csv_exports_include_group_details(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Ekspor Mahasiswa',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'status' => 'accepted',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'accepted',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'accepted',
        ]);

        $dosen = User::factory()->create([
            'role' => 'dosen',
            'university_id' => $this->university->id,
        ]);

        $placement = Placement::create([
            'application_id' => $leaderApp->id,
            'mentor_id' => $this->mentor->id,
            'academic_advisor_id' => $dosen->id,
            'agency_profile_id' => $this->admin->agency_profile_id,
        ]);

        $univPic = User::factory()->create([
            'role' => 'universitas',
            'university_id' => $this->university->id,
            'university' => $this->university->name,
        ]);

        // Test University Export
        $univResponse = $this->actingAs($univPic)->get(route('university.students.export'));
        $univResponse->assertStatus(200);
        $univContent = $univResponse->streamedContent();
        $this->assertStringContainsString('Tipe Pendaftaran', $univContent);
        $this->assertStringContainsString('Kelompok Magang', $univContent);
        $this->assertStringContainsString('Tim Ekspor Mahasiswa', $univContent);
        $this->assertStringContainsString('Kelompok (Ketua)', $univContent);

        // Test Lecturer Export
        $lecturerResponse = $this->actingAs($dosen)->get(route('lecturer.monitoring.export'));
        $lecturerResponse->assertStatus(200);
        $lecturerContent = $lecturerResponse->streamedContent();
        $this->assertStringContainsString('Tipe Pendaftaran', $lecturerContent);
        $this->assertStringContainsString('Kelompok Magang', $lecturerContent);
        $this->assertStringContainsString('Tim Ekspor Mahasiswa', $lecturerContent);
    }

    public function test_admin_applications_index_displays_group_as_single_row_with_members_accordion(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Kolaborasi Surabaya',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'status' => 'pending',
            'letter_token' => 'GRPVIEWTOKEN',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.applications.index'));

        $response->assertOk();
        $response->assertSee('Jalur Kelompok');
        $response->assertSee('Tim Kolaborasi Surabaya');
        $response->assertSee($group->code);
        $response->assertSee('Daftar Peserta Magang Anggota: Tim Kolaborasi Surabaya');
        $response->assertSee($this->leader->name);
        $response->assertSee($this->member->name);

        // Aksi Kelompok sekarang dipusatkan di halaman Detail sesuai permintaan user
        $detailResponse = $this->actingAs($this->admin)->get(route('admin.applications.show', $leaderApp->id));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Proses Pengajuan Tim');
    }

    public function test_admin_can_update_entire_group_status_serentak(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Terpadu',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.groups.update_status', $group->id), [
            'status' => 'accepted',
            'mentor_id' => $this->mentor->id,
        ]);

        $response->assertRedirect();
        $group->refresh();
        $leaderApp->refresh();
        $memberApp->refresh();

        $this->assertEquals('waiting_approval', $group->status);
        $this->assertEquals('waiting_approval', $leaderApp->statusValue());
        $this->assertEquals('waiting_approval', $memberApp->statusValue());
    }

    public function test_group_status_update_rejects_mentor_outside_placement_agency_or_non_mentor_account(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Validasi Mentor',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $otherAgency = AgencyProfile::create([
            'agency_name' => 'Dinas Komunikasi dan Informatika Kota Surabaya',
            'acronym' => 'DISKOMINFO',
            'address' => 'Jl. Jimerto',
        ]);
        $foreignMentor = User::factory()->create([
            'role' => 'mentor',
            'agency_profile_id' => $otherAgency->id,
        ]);

        foreach ([$foreignMentor->id, $this->member->id] as $invalidMentorId) {
            $response = $this->actingAs($this->admin)->put(route('admin.groups.update_status', $group->id), [
                'status' => 'accepted',
                'mentor_id' => $invalidMentorId,
            ]);

            $response->assertSessionHasErrors('mentor_id');
            $this->assertEquals('pending', $leaderApp->refresh()->statusValue());
            $this->assertDatabaseMissing('placements', ['mentor_id' => $invalidMentorId]);
        }
    }

    public function test_admin_can_update_individual_member_status_independently(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Parsial',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        // Tolak hanya memberApp dengan sync_group = 0
        $response = $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $memberApp->id), [
            'status' => 'rejected',
            'rejection_note' => 'Dokumen transkrip tidak valid',
            'sync_group' => '0',
        ]);

        $response->assertRedirect();
        $leaderApp->refresh();
        $memberApp->refresh();

        $this->assertEquals('rejected', $memberApp->statusValue());
        // Ketua tetap pending, tidak ikut ditolak
        $this->assertEquals('pending', $leaderApp->statusValue());
    }

    public function test_group_member_limit_enforces_safe_maximum_of_100(): void
    {
        $this->assertEquals(100, Unit::MAX_GROUP_MEMBERS);
    }

    public function test_reduced_group_limit_blocks_draft_until_leader_removes_excess_member(): void
    {
        $this->actingAs($this->leader)->post(route('student.group.create'), [
            'unit_id' => $this->unit->id, 'start_date' => '2027-01-01', 'end_date' => '2027-03-01',
        ])->assertSessionHas('success');
        $group = InternshipGroup::sole();
        $extra = User::factory()->create(['role' => 'mahasiswa', 'university_id' => $this->university->id]);
        $extra->studentProfile()->create([
            'nim' => '11003', 'universitas' => $this->university->name, 'jurusan' => 'Informatika',
            'phone' => '08123456789', 'cv_path' => 'cv.pdf', 'id_card_path' => 'ktm.pdf',
        ]);
        foreach ([$this->member, $extra] as $student) {
            $this->actingAs($student)->post(route('student.group.join'), ['group_code' => $group->code])->assertSessionHas('success');
        }

        app(SystemSettings::class)->save(['pendaftaran.kelompok.maks_anggota' => 2], $this->admin);
        $this->assertSame(2, $this->unit->effective_max_group_members);
        $this->actingAs($this->leader)->get(route('student.application.create'))->assertOk()
            ->assertSee('Kurangi anggota sebelum mengirim pengajuan.')->assertDontSee('Kirim Pengajuan Kelompok Sekarang');
        $this->post(route('student.group.submit'))->assertSessionHasErrors('anggota');
        $this->assertSame('draft', $group->fresh()->status);
        $this->assertSame(3, $group->applications()->where('status', 'draft')->count());

        $this->post(route('student.group.remove_member'), [
            'application_id' => $group->applications()->where('user_id', $extra->id)->firstOrFail()->id,
        ])->assertSessionHas('success');
        $this->actingAs($extra)->post(route('student.group.join'), ['group_code' => $group->code])
            ->assertSessionHas('error', 'Kelompok ini sudah penuh sehingga anggota baru tidak bisa ditambahkan.');
        $this->actingAs($this->leader)->post(route('student.group.submit'), [
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 5, 'application/pdf'),
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 5, 'application/pdf'),
        ])->assertSessionHas('success');
        $this->assertSame(2, $group->applications()->where('status', 'pending')->count());
        $this->unit->update(['quota' => 1]);
        $this->assertLessThanOrEqual(1, $this->unit->effective_max_group_members);
    }

    public function test_pesan_kelompok_penuh_tidak_menyebut_angka(): void
    {
        $this->actingAs($this->leader)->post(route('student.group.create'), [
            'name' => 'Tim Penuh',
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(65)->toDateString(),
        ]);
        $group = InternshipGroup::where('leader_user_id', $this->leader->id)->firstOrFail();

        // Ketua sudah 1 pengajuan; tambah 99 anggota sehingga kelompok tepat di batas.
        foreach (User::factory()->count(Unit::MAX_GROUP_MEMBERS - 1)->create(['role' => 'mahasiswa']) as $anggota) {
            Application::create([
                'user_id' => $anggota->id, 'unit_id' => $this->unit->id, 'group_id' => $group->id,
                'role_in_group' => 'member', 'status' => 'draft',
                'start_date' => $group->start_date, 'end_date' => $group->end_date,
            ]);
        }

        $this->actingAs($this->member)->post(route('student.group.join'), ['group_code' => $group->code])
            ->assertSessionHas('error', 'Kelompok ini sudah penuh sehingga anggota baru tidak bisa ditambahkan.');

        $this->assertSame(Unit::MAX_GROUP_MEMBERS, $group->applications()->count());
    }

    public function test_supervisor_approve_from_member_application_approves_all_group_members_together(): void
    {
        $supervisor = User::factory()->create([
            'role' => 'supervisor',
            'agency_profile_id' => $this->unit->agency_profile_id,
        ]);

        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Riset Naskah Kuno',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            'status' => 'waiting_approval',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'waiting_approval',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'waiting_approval',
        ]);

        // Supervisor approves directly through memberApp (not leader)
        $response = $this->actingAs($supervisor)->post(route('supervisor.applications.approve', $memberApp->id));
        $response->assertRedirect(route('supervisor.applications.index'));
        $response->assertSessionHas('success');

        $group->refresh();
        $leaderApp->refresh();
        $memberApp->refresh();

        // Both members and group are now approved
        $this->assertEquals('accepted', $group->status);
        $this->assertEquals('accepted', $leaderApp->statusValue());
        $this->assertEquals('accepted', $memberApp->statusValue());

        // Both have placements created
        $this->assertDatabaseHas('placements', ['application_id' => $leaderApp->id]);
        $this->assertDatabaseHas('placements', ['application_id' => $memberApp->id]);

        // Check menu names in navbar
        $dashboardResponse = $this->actingAs($supervisor)->get(route('supervisor.dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Pengajuan');
        $dashboardResponse->assertSee('Sertifikat');
        $dashboardResponse->assertDontSee('Persetujuan Pengajuan');
        $dashboardResponse->assertDontSee('Pengesahan Sertifikat');
    }

    public function test_closing_the_period_prevents_a_new_member_from_joining_a_draft(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Uji',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => '2027-02-01',
            'end_date' => '2027-04-01',
            'status' => 'draft',
        ]);
        app(SystemSettings::class)->save(['pendaftaran.pengajuan.mode' => 'tutup'], $this->admin);
        $this->actingAs($this->member)->post(route('student.group.join'), ['group_code' => $group->code])
            ->assertSessionHas('error', 'Periode pengajuan magang baru sedang ditutup.');
        $this->assertDatabaseMissing('applications', ['user_id' => $this->member->id]);
    }

    public function test_rejected_members_are_not_overwritten_when_other_group_members_are_approved_and_can_resubmit_back_to_group(): void
    {
        Storage::fake('local');

        $supervisor = User::factory()->create([
            'role' => 'supervisor',
            'agency_profile_id' => $this->unit->agency_profile_id,
        ]);

        // Buat anggota ke-3 agar ada skenario beberapa anggota salah (2 ditolak, 1 lanjut)
        $member2 = User::factory()->create([
            'role' => 'mahasiswa',
            'university_id' => $this->university->id,
            'university' => $this->university->name,
        ]);
        StudentProfile::create([
            'user_id' => $member2->id,
            'nim' => '22051204999',
            'universitas' => $this->university->name,
            'university_id' => $this->university->id,
            'jurusan' => 'Teknik Informatika',
            'phone' => '081234567800',
            'cv_path' => 'documents/student-profiles/old_cv_2.pdf',
            'transcript_path' => 'documents/student-profiles/old_transkrip_2.pdf',
            'id_card_path' => 'documents/student-profiles/old_ktm_2.pdf',
        ]);

        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Perbaikan Berkas',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'proposal_letter_path' => 'documents/applications/proposal_tim.pdf',
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
            'cv_path' => $this->leader->studentProfile->cv_path,
            'transcript_path' => $this->leader->studentProfile->transcript_path,
            'id_card_path' => $this->leader->studentProfile->id_card_path,
            'proposal_letter_path' => $group->proposal_letter_path,
        ]);

        $member1App = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
            'cv_path' => $this->member->studentProfile->cv_path,
            'transcript_path' => $this->member->studentProfile->transcript_path,
            'id_card_path' => $this->member->studentProfile->id_card_path,
            'proposal_letter_path' => $group->proposal_letter_path,
        ]);

        $member2App = Application::create([
            'user_id' => $member2->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
            'cv_path' => $member2->studentProfile->cv_path,
            'transcript_path' => $member2->studentProfile->transcript_path,
            'id_card_path' => $member2->studentProfile->id_card_path,
            'proposal_letter_path' => $group->proposal_letter_path,
        ]);

        // 1. Admin menolak 2 anggota (member1 & member2) secara mandiri karena berkas salah (sync_group = 0)
        $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $member1App->id), [
            'status' => 'rejected',
            'rejection_note' => 'Transkrip nilai buram, mohon unggah ulang',
            'sync_group' => '0',
        ])->assertRedirect();

        $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $member2App->id), [
            'status' => 'rejected',
            'rejection_note' => 'KTM tidak terbaca, mohon unggah ulang',
            'sync_group' => '0',
        ])->assertRedirect();

        $group->refresh();
        $leaderApp->refresh();
        $member1App->refresh();
        $member2App->refresh();

        $this->assertEquals('rejected', $member1App->statusValue());
        $this->assertEquals('rejected', $member2App->statusValue());
        $this->assertEquals('pending', $leaderApp->statusValue());
        $this->assertEquals('pending', $group->status);

        // 2. Admin memproses anggota yang valid (leaderApp) dengan sync_group = 1 -> member1 & member2 TIDAK boleh ikut berubah
        $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $leaderApp->id), [
            'status' => 'waiting_approval',
            'mentor_id' => $this->mentor->id,
            'sync_group' => '1',
        ])->assertRedirect();

        // 3. Supervisor menyetujui (approve) kelompok -> hanya leaderApp yang accepted, member1 & member2 tetap rejected
        $this->actingAs($supervisor)->post(route('supervisor.applications.approve', $leaderApp->id))
            ->assertRedirect(route('supervisor.applications.index'));

        $leaderApp->refresh();
        $member1App->refresh();
        $member2App->refresh();
        $group->refresh();

        $this->assertEquals('accepted', $leaderApp->statusValue());
        $this->assertEquals('rejected', $member1App->statusValue());
        $this->assertEquals('rejected', $member2App->statusValue());
        $this->assertDatabaseHas('placements', ['application_id' => $leaderApp->id]);
        $this->assertDatabaseMissing('placements', ['application_id' => $member1App->id]);

        // 4. Member 1 memperbaiki proposal dan mengirim ulang ke kelompoknya via student.group.resubmit
        app(SystemSettings::class)->save(['pendaftaran.pengajuan.mode' => 'tutup'], $this->admin);
        $newProposal = UploadedFile::fake()->create('proposal_perbaikan.pdf', 200, 'application/pdf');
        $resubmitResp = $this->actingAs($this->member)->post(route('student.group.resubmit'), [
            'proposal_kampus' => $newProposal,
        ]);
        $resubmitResp->assertRedirect(route('student.application.create'));
        $resubmitResp->assertSessionHas('success');

        $member1App->refresh();
        $this->assertEquals('pending', $member1App->statusValue());
        $this->assertEquals($group->id, $member1App->group_id);
        $this->assertNull($member1App->rejection_note);

        // 5. Member 2 memperbaiki berkas di profil lalu memasukkan kembali Kode Kelompok di student.group.join -> otomatis kembali ke kelompoknya!
        $this->actingAs($member2)->post(route('student.group.join'), [
            'group_code' => $group->code,
        ])->assertRedirect(route('student.application.create'));

        $member2App->refresh();
        $this->assertEquals('pending', $member2App->statusValue());
        $this->assertEquals($group->id, $member2App->group_id);

        // 6. Admin Dinas menyetujui pengajuan susulan Member 1 (Double ACC -> waiting_approval) dengan sync_group = 1
        // Pastikan Leader yang sudah accepted TIDAK ter-downgrade ke waiting_approval!
        $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $member1App->id), [
            'status' => 'accepted',
            'sync_group' => '1',
        ])->assertRedirect();

        $leaderApp->refresh();
        $member1App->refresh();
        $member2App->refresh();
        $group->refresh();

        $this->assertEquals('accepted', $leaderApp->statusValue());
        $this->assertEquals('waiting_approval', $member1App->statusValue());
        $this->assertEquals('waiting_approval', $member2App->statusValue());
        $this->assertEquals('accepted', $group->status);

        // 7. Supervisor meng-ACC pengajuan susulan -> ketiganya accepted dengan nomor surat dan mentor yang sama
        $this->actingAs($supervisor)->post(route('supervisor.applications.approve', $member1App->id))
            ->assertRedirect(route('supervisor.applications.index'));

        $leaderApp->refresh();
        $member1App->refresh();
        $member2App->refresh();

        $this->assertEquals('accepted', $leaderApp->statusValue());
        $this->assertEquals('accepted', $member1App->statusValue());
        $this->assertEquals('accepted', $member2App->statusValue());
        $this->assertEquals($leaderApp->letter_number, $member1App->letter_number);
        $this->assertEquals($leaderApp->letter_number, $member2App->letter_number);
        $this->assertDatabaseHas('placements', ['application_id' => $member1App->id, 'mentor_id' => $this->mentor->id]);
        $this->assertDatabaseHas('placements', ['application_id' => $member2App->id, 'mentor_id' => $this->mentor->id]);
    }

    public function test_admin_can_still_reject_entire_group_at_once(): void
    {
        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Ditolak Penuh',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(70)->toDateString(),
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        // Tolak seluruh 1 kelompok sekaligus dengan sync_group = 1
        $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $leaderApp->id), [
            'status' => 'rejected',
            'rejection_note' => 'Kuota bidang pada periode tersebut dialokasikan untuk kegiatan kedinasan',
            'sync_group' => '1',
        ])->assertRedirect();

        $group->refresh();
        $leaderApp->refresh();
        $memberApp->refresh();

        $this->assertEquals('rejected', $group->status);
        $this->assertEquals('rejected', $leaderApp->statusValue());
        $this->assertEquals('rejected', $memberApp->statusValue());
    }

    public function test_group_and_all_members_transition_to_active_together_when_start_date_passed_during_approval(): void
    {
        $supervisor = User::factory()->create([
            'role' => 'supervisor',
            'agency_profile_id' => $this->unit->agency_profile_id,
        ]);

        $yesterday = now()->subDay()->toDateString();
        $threeMonthsLater = now()->addMonths(3)->toDateString();

        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim Riset Mulai Kemarin',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $yesterday,
            'end_date' => $threeMonthsLater,
            'status' => 'pending',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $yesterday,
            'end_date' => $threeMonthsLater,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'pending',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $yesterday,
            'end_date' => $threeMonthsLater,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'pending',
        ]);

        // 1. Admin Dinas verifikasi kelompok -> status waiting_approval (Double ACC)
        $this->actingAs($this->admin)->put(route('admin.applications.updateStatus', $leaderApp->id), [
            'status' => 'accepted',
            'mentor_id' => $this->mentor->id,
            'sync_group' => '1',
        ])->assertRedirect();

        $leaderApp->refresh();
        $memberApp->refresh();
        $group->refresh();

        $this->assertEquals('waiting_approval', $leaderApp->statusValue());
        $this->assertEquals('waiting_approval', $memberApp->statusValue());

        // 2. Supervisor setujui kelompok -> karena start_date kemarin (sehari lalu), status langsung ACTIVE untuk KETUA, ANGGOTA, & GRUP!
        $this->actingAs($supervisor)->post(route('supervisor.applications.approve', $leaderApp->id))
            ->assertRedirect(route('supervisor.applications.index'));

        $leaderApp->refresh();
        $memberApp->refresh();
        $group->refresh();

        $this->assertEquals('active', $leaderApp->statusValue());
        $this->assertEquals('active', $memberApp->statusValue());
        $this->assertEquals('active', $group->status);

        // Pastikan placement ketua dan anggota sama-sama terpasang mentor
        $this->assertDatabaseHas('placements', ['application_id' => $leaderApp->id, 'mentor_id' => $this->mentor->id]);
        $this->assertDatabaseHas('placements', ['application_id' => $memberApp->id, 'mentor_id' => $this->mentor->id]);
    }

    public function test_auto_activate_on_one_member_activates_entire_group_and_siblings_synchronously(): void
    {
        $yesterday = now()->subDay()->toDateString();
        $threeMonthsLater = now()->addMonths(3)->toDateString();

        $group = InternshipGroup::create([
            'code' => InternshipGroup::generateUniqueCode(),
            'name' => 'Tim On The Fly Sync',
            'leader_user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $yesterday,
            'end_date' => $threeMonthsLater,
            'status' => 'accepted',
        ]);

        $leaderApp = Application::create([
            'user_id' => $this->leader->id,
            'unit_id' => $this->unit->id,
            'start_date' => $yesterday,
            'end_date' => $threeMonthsLater,
            'group_id' => $group->id,
            'role_in_group' => 'leader',
            'status' => 'accepted',
        ]);

        $memberApp = Application::create([
            'user_id' => $this->member->id,
            'unit_id' => $this->unit->id,
            'start_date' => $yesterday,
            'end_date' => $threeMonthsLater,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'accepted',
        ]);

        Placement::create([
            'application_id' => $leaderApp->id,
            'mentor_id' => $this->mentor->id,
            'certificate_hash' => 'hash-lead-test',
        ]);

        // Sebelum login, keduanya masih accepted
        $this->assertEquals('accepted', $leaderApp->statusValue());
        $this->assertEquals('accepted', $memberApp->statusValue());
        $this->assertEquals('accepted', $group->status);

        // Ketua login ke dashboard mahasiswa
        $this->actingAs($this->leader)->get(route('dashboard'))->assertOk();

        $leaderApp->refresh();
        $memberApp->refresh();
        $group->refresh();

        // KETUA, ANGGOTA, & GRUP wajib 100% tersinkronisasi menjadi ACTIVE serentak!
        $this->assertEquals('active', $leaderApp->statusValue());
        $this->assertEquals('active', $memberApp->statusValue(), 'Anggota kelompok harus otomatis bertransisi ke active bersama ketua!');
        $this->assertEquals('active', $group->status, 'Record InternshipGroup harus otomatis bertransisi ke active!');

        // Placement anggota mewarisi mentor dari penempatan yang sudah ada
        $this->assertDatabaseHas('placements', [
            'application_id' => $memberApp->id,
            'mentor_id' => $this->mentor->id,
        ]);
    }

    public function test_admin_downloads_complete_private_group_pdfs_with_mixed_member_files(): void
    {
        $group = InternshipGroup::create([
            'code' => 'GRP-BUNDLE', 'unit_id' => $this->unit->id, 'leader_user_id' => $this->leader->id,
            'start_date' => '2026-01-01', 'end_date' => '2026-02-01',
        ]);
        foreach ([$this->leader, $this->member] as $student) {
            Application::create([
                'user_id' => $student->id, 'unit_id' => $this->unit->id, 'group_id' => $group->id,
                'start_date' => '2026-01-01', 'end_date' => '2026-02-01', 'status' => 'pending',
            ]);
        }
        $pdf = Pdf::loadHTML('<p>Halaman 1</p><div style="page-break-before: always">Halaman 2</div>')->output();
        Storage::disk('local')->put($this->leader->studentProfile->cv_path, $pdf);
        Storage::disk('public')->put($this->member->studentProfile->cv_path, $pdf);
        $image = UploadedFile::fake()->image('ktp.png', 60, 40);
        Storage::disk('local')->put('documents/ktp.png', $image->getContent());
        $this->leader->studentProfile->update(['id_card_path' => 'documents/ktp.png']);

        $cv = route('admin.groups.documents', [$group, 'cv']);
        $identity = route('admin.groups.documents', [$group, 'identitas']);
        $other = User::factory()->create(['role' => 'admin', 'agency_profile_id' => AgencyProfile::create(['agency_name' => 'Instansi lain'])->id]);
        $this->actingAs($other)->getJson($cv)->assertForbidden();
        $this->actingAs($this->leader)->getJson($cv)->assertForbidden();

        // Manifest: satu entri per anggota, urut sesuai pengajuan; PDF digabung di peramban (tanpa Node di server).
        $manifest = $this->actingAs($this->admin)->getJson($cv)->assertOk()
            ->assertJsonPath('filename', 'CV-Kelompok-'.$group->id.'.pdf')
            ->assertJsonCount(2, 'files')
            ->assertJsonPath('files.0.name', $this->leader->name)
            ->assertJsonPath('files.0.type', 'application/pdf')
            ->assertJsonPath('files.1.name', $this->member->name);

        // Berkas tiap anggota disajikan lewat route berizin (disk privat maupun publik lama).
        foreach ($manifest->json('files') as $entry) {
            $file = $this->get($entry['url'])->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $file->streamedContent() ?: file_get_contents($file->baseResponse->getFile()->getPathname()));
            $this->actingAs($other)->get($entry['url'])->assertForbidden();
            $this->actingAs($this->admin);
        }

        // Supervisor (Kepala Dinas) instansi yang sama boleh, meskipun tercatat di bidang lain; admin bidang lain tidak.
        $otherUnit = Unit::create(['agency_profile_id' => $this->unit->agency_profile_id, 'name' => 'Bidang Lain', 'quota' => 5]);
        $supervisor = User::factory()->create(['role' => 'supervisor', 'agency_profile_id' => $this->unit->agency_profile_id, 'unit_id' => $otherUnit->id]);
        $this->actingAs($supervisor)->getJson($cv)->assertOk()->assertJsonCount(2, 'files');
        $unitAdmin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $this->unit->agency_profile_id, 'unit_id' => $otherUnit->id]);
        $this->actingAs($unitAdmin)->getJson($cv)->assertForbidden();
        $this->actingAs($this->admin);
        // Anggota kelompok lain tidak dapat diambil lewat kelompok ini.
        $outsider = Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id, 'unit_id' => $this->unit->id,
            'start_date' => '2026-01-01', 'end_date' => '2026-02-01', 'status' => 'pending',
        ]);
        $this->get(route('admin.groups.documents.file', [$group, 'cv', $outsider]))->assertNotFound();

        // Berkas belum lengkap: pesan menyebut nama anggota (JSON untuk peramban, flash untuk akses langsung).
        $this->getJson($identity)->assertStatus(422)->assertJsonPath('message', fn ($text) => str_contains($text, $this->member->name));
        $this->get($identity)->assertRedirect()->assertSessionHas('error', fn ($text) => str_contains($text, $this->member->name));

        Storage::disk('local')->put($this->member->studentProfile->id_card_path, $pdf);
        $this->getJson($identity)->assertOk()
            ->assertJsonPath('files.0.type', 'image/png')
            ->assertJsonPath('files.1.type', 'application/pdf');

        app(SystemSettings::class)->save(['pendaftaran.berkas.mahasiswa.cv.wajib' => false], $this->admin);
        $this->leader->studentProfile->update(['cv_path' => 'documents/ktp.png']);
        $this->member->studentProfile->update(['cv_path' => null]);
        $manifest = $this->getJson($cv)->assertOk()->assertJsonCount(1, 'files')
            ->assertJsonPath('files.0.type', 'image/png');
        $this->get($manifest->json('files.0.url'))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->leader->studentProfile->update(['cv_path' => null]);
        $this->getJson($cv)->assertStatus(422)->assertJsonPath('message', 'Belum ada berkas CV yang dapat digabungkan.');
    }
}
