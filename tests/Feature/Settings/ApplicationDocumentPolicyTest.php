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

class ApplicationDocumentPolicyTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $this->unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji', 'quota' => 10]);
        $this->admin = User::factory()->create(['role' => 'super_admin']);
    }

    private function participant(bool $school): User
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->studentProfile()->create([
            'nim' => (string) $user->id,
            'education_level' => $school ? University::TYPE_SCHOOL : University::TYPE_COLLEGE,
            'universitas' => $school ? 'Sekolah Uji' : 'Kampus Uji',
            'jurusan' => 'Informatika',
            'phone' => '0800000000',
            'cv_path' => $school ? null : 'documents/cv.pdf',
            'id_card_path' => $school ? null : 'documents/ktm.pdf',
        ]);

        return $user;
    }

    private function dates(): array
    {
        return ['unit_id' => $this->unit->id, 'start_date' => '2027-01-01', 'end_date' => '2027-04-01'];
    }

    private function schoolRequirements(array $extra = []): void
    {
        app(SystemSettings::class)->save($extra + [
            'pendaftaran.berkas.siswa.cv.wajib' => false,
            'pendaftaran.berkas.siswa.id_card.wajib' => false,
            'pendaftaran.berkas.siswa.surat_pengantar.wajib' => false,
            'pendaftaran.berkas.siswa.proposal_kampus.wajib' => false,
        ], $this->admin);
    }

    public function test_school_policy_validates_optional_uploads_and_keeps_college_requirements(): void
    {
        $this->schoolRequirements([
            'pendaftaran.berkas.siswa.proposal_kampus.format' => 'png',
            'pendaftaran.berkas.siswa.proposal_kampus.maks_mb' => 1,
        ]);
        $college = $this->participant(false);
        $school = $this->participant(true);
        $url = route('student.application.store');
        $this->actingAs($college)->post($url, $this->dates())->assertSessionHasErrors(['surat_pengantar', 'proposal_kampus']);
        $this->actingAs($school)->post($url, $this->dates() + ['proposal_kampus' => UploadedFile::fake()->create('daftar.pdf', 5, 'application/pdf')])
            ->assertSessionHasErrors('proposal_kampus');
        $this->post($url, $this->dates() + ['proposal_kampus' => UploadedFile::fake()->create('daftar.png', 1025, 'image/png')])
            ->assertSessionHasErrors('proposal_kampus');
        $this->assertDatabaseCount('applications', 0);
        $this->post($url, $this->dates() + ['proposal_kampus' => UploadedFile::fake()->create('daftar.png', 1024, 'image/png')])
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $record = Application::sole();
        $this->assertNull($record->proposal_letter_path);
        $document = $record->documents()->sole();
        $this->assertSame('Proposal Kampus', $document->document_type);
        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_school_profile_can_be_saved_before_upload_and_checks_replacement_format_and_size(): void
    {
        $this->schoolRequirements([
            'pendaftaran.berkas.siswa.cv.wajib' => true,
            'pendaftaran.berkas.siswa.cv.format' => 'png',
            'pendaftaran.berkas.siswa.cv.maks_mb' => 1,
        ]);
        $student = $this->participant(true);
        $school = University::create(['name' => 'Sekolah Uji', 'code' => 'SU', 'institution_type' => University::TYPE_SCHOOL]);
        $payload = [
            'name' => 'Peserta Uji', 'nim' => '0101', 'phone' => '08123456789',
            'jurusan' => 'Informatika', 'education_level' => University::TYPE_SCHOOL, 'university_id' => $school->id,
        ];
        $url = route('student.profile.update');
        $this->actingAs($student)->post($url, $payload)->assertSessionHasNoErrors();
        $this->assertFalse($student->fresh()->studentProfile->hasCompletePersonalDocuments());
        $this->post($url, $payload + ['cv' => UploadedFile::fake()->create('cv.pdf', 80, 'application/pdf')])->assertSessionHasErrors('cv');
        $this->post($url, $payload + ['cv' => UploadedFile::fake()->image('cv.png')->size(1025)])->assertSessionHasErrors('cv');
        $this->post($url, $payload + ['cv' => UploadedFile::fake()->image('cv.png')])->assertSessionHasNoErrors();
        $profile = $student->fresh()->studentProfile;
        $this->assertTrue($profile->hasCompletePersonalDocuments());
        Storage::disk('local')->assertExists($profile->cv_path);
    }

    public function test_group_submission_and_revision_accept_missing_optional_documents(): void
    {
        $this->schoolRequirements();
        $leader = $this->participant(true);
        $member = $this->participant(true);
        $this->actingAs($leader)->post(route('student.group.create'), $this->dates())->assertSessionHas('success');
        $group = InternshipGroup::sole();
        $this->actingAs($member)->post(route('student.group.join'), ['group_code' => $group->code])->assertSessionHas('success');
        $this->actingAs($leader)->post(route('student.group.submit'))->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertSame(2, $group->applications()->where('status', 'pending')->count());
        $this->assertDatabaseCount('application_documents', 0);
        $group->applications()->update(['status' => 'rejected']);
        $this->schoolRequirements(['pendaftaran.berkas.siswa.cv.wajib' => true]);
        $leader->studentProfile()->update(['cv_path' => 'documents/cv-ketua.pdf']);
        $this->actingAs($leader->fresh())->post(route('student.group.resubmit'), ['resubmit_entire_group' => 1])
            ->assertSessionHasErrors('anggota');
        $this->assertSame(2, $group->applications()->where('status', 'rejected')->count());
        $this->schoolRequirements();
        $leader->studentProfile()->update(['cv_path' => null]);
        $this->actingAs($leader->fresh());
        $this->post(route('student.group.resubmit'), ['resubmit_entire_group' => 1])->assertSessionHas('success');
        $this->assertSame(2, $group->applications()->where('status', 'pending')->count());
        $this->assertDatabaseCount('application_documents', 0);
    }
}
