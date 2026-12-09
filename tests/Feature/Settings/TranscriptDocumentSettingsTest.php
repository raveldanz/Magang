<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\ParticipantDocumentPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Transkrip nilai/rapor: bawaannya tidak diminta dan tidak tampil. Super Admin dapat
 * menampilkannya per jalur, lalu mengatur wajib, format, dan ukuran seperti berkas lain.
 */
class TranscriptDocumentSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Unit $unit;

    private University $college;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $this->unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji', 'quota' => 10]);
        $this->admin = User::factory()->create(['role' => 'super_admin']);
        $this->college = University::create(['name' => 'Kampus Uji', 'code' => 'KU', 'institution_type' => University::TYPE_COLLEGE]);
    }

    private function participant(?string $transcriptPath = null): User
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->studentProfile()->create([
            'nim' => (string) $user->id,
            'education_level' => University::TYPE_COLLEGE,
            'universitas' => 'Kampus Uji',
            'university_id' => $this->college->id,
            'jurusan' => 'Informatika',
            'phone' => '0800000000',
            'cv_path' => 'documents/cv.pdf',
            'id_card_path' => 'documents/ktm.pdf',
            'transcript_path' => $transcriptPath,
        ]);

        return $user;
    }

    private function profilePayload(): array
    {
        return [
            'name' => 'Peserta Uji', 'nim' => '0101', 'phone' => '08123456789',
            'jurusan' => 'Informatika', 'education_level' => University::TYPE_COLLEGE, 'university_id' => $this->college->id,
        ];
    }

    private function applicationPayload(): array
    {
        return [
            'unit_id' => $this->unit->id, 'start_date' => '2027-01-01', 'end_date' => '2027-04-01',
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 50, 'application/pdf'),
            'proposal_kampus' => UploadedFile::fake()->create('proposal.pdf', 50, 'application/pdf'),
        ];
    }

    private function showTranscript(bool $required = true): void
    {
        app(SystemSettings::class)->save([
            'pendaftaran.berkas.mahasiswa.transkrip.tampil' => true,
            'pendaftaran.berkas.mahasiswa.transkrip.wajib' => $required,
        ], $this->admin);
    }

    public function test_transkrip_bawaannya_tidak_tampil_dan_tidak_diminta(): void
    {
        foreach ([false, true] as $school) {
            $policy = new ParticipantDocumentPolicy($school);
            $this->assertFalse($policy->enabled('transkrip'));
            $this->assertFalse($policy->required('transkrip'));
            $this->assertTrue($policy->enabled('cv'));
        }

        $this->actingAs($this->admin)->get('/admin/pengaturan-sistem/pendaftaran/berkas-mahasiswa')
            ->assertOk()
            ->assertSee('settings[pendaftaran.berkas.mahasiswa.transkrip.tampil]', false);

        // Unggahan transkrip diabaikan selama tidak ditampilkan; profil tetap lengkap tanpa transkrip.
        $student = $this->participant();
        $this->actingAs($student)->post(route('student.profile.update'), $this->profilePayload() + [
            'transkrip' => UploadedFile::fake()->create('transkrip.pdf', 50, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $profile = $student->fresh()->studentProfile;
        $this->assertNull($profile->transcript_path);
        $this->assertTrue($profile->hasCompletePersonalDocuments());

        // Transkrip lama di profil tidak ikut terlampir pada pengajuan selama tidak ditampilkan.
        $legacy = $this->participant('documents/transkrip-lama.pdf');
        $this->actingAs($legacy)->post(route('student.application.store'), $this->applicationPayload())
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $application = Application::where('user_id', $legacy->id)->sole();
        $this->assertNull($application->transcript_path);
        $this->assertFalse($application->documents()->where('document_type', Application::TRANSCRIPT_DOCUMENT)->exists());
    }

    public function test_transkrip_yang_ditampilkan_dan_wajib_diunggah_di_profil_lalu_terlampir_pada_pengajuan(): void
    {
        $this->showTranscript();
        $student = $this->participant();
        $this->assertFalse($student->studentProfile->hasCompletePersonalDocuments());

        $this->actingAs($student)->get(route('student.profile.edit'))->assertOk()->assertSee('Transkrip Nilai / Rapor');
        $this->post(route('student.application.store'), $this->applicationPayload())->assertRedirect();
        $this->assertDatabaseCount('applications', 0);

        $this->post(route('student.profile.update'), $this->profilePayload() + [
            'transkrip' => UploadedFile::fake()->create('transkrip.docx', 50, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ])->assertSessionHasErrors('transkrip');

        $this->post(route('student.profile.update'), $this->profilePayload() + [
            'transkrip' => UploadedFile::fake()->create('transkrip.pdf', 50, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $profile = $student->fresh()->studentProfile;
        Storage::disk('local')->assertExists($profile->transcript_path);
        $this->assertTrue($profile->hasCompletePersonalDocuments());

        $this->actingAs($student->fresh())->post(route('student.application.store'), $this->applicationPayload())
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $application = Application::sole();
        $this->assertSame($profile->transcript_path, $application->transcript_path);
        $this->assertSame(
            $profile->transcript_path,
            $application->documents()->where('document_type', Application::TRANSCRIPT_DOCUMENT)->value('file_path')
        );
    }

    public function test_transkrip_opsional_tidak_menahan_pengajuan(): void
    {
        $this->showTranscript(required: false);
        $student = $this->participant();

        $this->assertTrue($student->studentProfile->hasCompletePersonalDocuments());
        $this->actingAs($student)->post(route('student.application.store'), $this->applicationPayload())
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertFalse(Application::sole()->documents()->where('document_type', Application::TRANSCRIPT_DOCUMENT)->exists());
    }
}
