<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\InternshipGroup;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationTrackAdmissionTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $this->unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji', 'quota' => 8]);
    }

    private function participant(bool $school): User
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->studentProfile()->create([
            'nim' => (string) $user->id,
            'education_level' => $school ? University::TYPE_SCHOOL : University::TYPE_COLLEGE,
            'universitas' => 'Institusi Uji',
            'jurusan' => 'Informatika',
            'phone' => '0800000000',
            'cv_path' => 'documents/cv.pdf',
            'id_card_path' => 'documents/identitas.pdf',
        ]);

        return $user;
    }

    private function closeSchoolTrack(): void
    {
        app(SystemSettings::class)->save(['pendaftaran.jalur.siswa' => false], User::factory()->create(['role' => 'super_admin']));
    }

    private function dates(): array
    {
        return ['unit_id' => $this->unit->id, 'start_date' => '2027-01-01', 'end_date' => '2027-03-01'];
    }

    private function uploads(): array
    {
        return [
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 10, 'application/pdf'),
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 10, 'application/pdf'),
        ];
    }

    public function test_closed_track_blocks_new_individual_group_and_join_requests_but_permits_a_verified_revision(): void
    {
        $student = $this->participant(true);
        $leader = $this->participant(false);
        $this->closeSchoolTrack();
        $this->actingAs($leader)->post(route('student.group.create'), $this->dates())->assertSessionHas('success');
        $group = InternshipGroup::sole();
        $notice = 'Pengajuan baru untuk jalur siswa sedang ditutup.';
        $this->actingAs($student)->get(route('student.application.create'))->assertOk()->assertSee($notice);
        $this->post(route('student.application.store'), $this->dates() + ['education_level' => University::TYPE_COLLEGE])->assertSessionHas('error', $notice);
        $this->post(route('student.group.create'), $this->dates())->assertSessionHas('error', $notice);
        $this->post(route('student.group.join'), ['group_code' => $group->code])->assertSessionHas('error', $notice);
        $this->assertDatabaseMissing('applications', ['user_id' => $student->id]);
        $rejected = Application::create($this->dates() + ['user_id' => $student->id, 'status' => 'rejected']);
        $this->post(route('student.application.store'), ['revision_id' => $rejected->id + 100])->assertSessionHas('error');
        $this->get(route('student.application.create'))->assertSee('Kirim perbaikan berkas');
        $this->post(route('student.application.store'), ['revision_id' => $rejected->id] + $this->uploads())->assertSessionHas('success');
        $this->assertDatabaseHas('applications', ['user_id' => $student->id, 'status' => 'pending']);
    }

    public function test_track_closure_after_join_blocks_submission_without_losing_the_draft(): void
    {
        $leader = $this->participant(false);
        $member = $this->participant(true);
        $this->actingAs($leader)->post(route('student.group.create'), $this->dates())->assertSessionHas('success');
        $group = InternshipGroup::sole();
        $this->actingAs($member)->post(route('student.group.join'), ['group_code' => $group->code])->assertSessionHas('success');
        $this->closeSchoolTrack();
        $this->actingAs($leader)->get(route('student.application.create'))->assertOk()
            ->assertSee("Jalur peserta untuk {$member->name} sedang ditutup.")
            ->assertDontSee('Kirim Pengajuan Kelompok Sekarang');
        $this->post(route('student.group.submit'), $this->uploads())->assertSessionHasErrors('anggota');
        $this->assertSame('draft', $group->refresh()->status);
        $this->assertSame(2, $group->applications()->where('status', 'draft')->count());
        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->actingAs($member)->post(route('student.group.leave'))->assertSessionHas('success');
        $this->assertSame(1, $group->applications()->count());
    }
}
