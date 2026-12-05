<?php

namespace Tests\Feature\Settings;

use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_requirements_apply_independently_and_existing_photo_satisfies_requirement(): void
    {
        Storage::fake('local');
        $school = University::create(['name' => 'Sekolah Uji', 'institution_type' => University::TYPE_SCHOOL]);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $payload = ['name' => 'Siswa Uji', 'nim' => '1234', 'education_level' => University::TYPE_SCHOOL, 'university_id' => $school->id];
        $url = route('student.profile.update');
        $this->actingAs($student)->post($url, $payload)->assertSessionHasErrors(['jurusan', 'phone']);
        app(SystemSettings::class)->save([
            'pendaftaran.profil.foto' => true,
            'pendaftaran.profil.telepon' => false,
            'pendaftaran.profil.jurusan' => false,
            'pendaftaran.profil.semester' => true,
        ], User::factory()->create(['role' => 'super_admin']));
        $this->post($url, $payload)->assertSessionHasErrors(['photo', 'semester']);
        $this->post($url, $payload + ['semester' => 4, 'phone' => 'abc'])->assertSessionHasErrors(['phone', 'semester']);
        $this->post($url, $payload + ['semester' => 12, 'photo' => UploadedFile::fake()->image('foto.jpg')])->assertSessionHasNoErrors();
        $profile = $student->fresh()->studentProfile;
        $this->assertNull($profile->phone);
        $this->assertNull($profile->jurusan);
        $this->actingAs($student->fresh())->post($url, $payload + ['semester' => 11])->assertSessionHasNoErrors();
        $this->assertSame($profile->photo, $profile->fresh()->photo);
    }
}
