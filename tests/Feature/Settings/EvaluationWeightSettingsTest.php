<?php

namespace Tests\Feature\Settings;

use App\Models\University;
use App\Models\User;
use App\Services\MasterUniversityService;
use App\Support\EvaluationPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationWeightSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_default_applies_to_new_directory_colleges_and_is_available_in_institution_forms(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $existing = University::create([
            'name' => 'Institut Mitra Lama',
            'evaluation_scheme' => 'both',
            'weight_mentor' => 45,
            'weight_lecturer' => 55,
        ]);
        $campusAdmin = User::factory()->create(['role' => 'universitas', 'university_id' => $existing->id]);
        $this->assertSame(['weight_mentor' => 40, 'weight_lecturer' => 60], EvaluationPolicy::defaultCombinedWeights());

        $url = route('admin.system_settings.show', ['category' => 'penilaian', 'section' => 'bobot']);
        $store = route('admin.system_settings.store');
        $payload = ['kategori' => 'penilaian', 'bagian' => 'bobot', 'berlaku' => 'sekarang'];
        $key = EvaluationPolicy::DEFAULT_MENTOR_WEIGHT_KEY;

        $this->actingAs($admin)->get($url)->assertOk()->assertSeeText('Bobot bawaan Mentor Lapangan (%)');
        foreach (['101', '-1', '37.5'] as $invalid) {
            $this->post($store, $payload + ['settings' => [$key => $invalid]])->assertSessionHasErrors('settings.'.$key);
        }
        $this->post($store, $payload + ['settings' => [$key => '37']])->assertSessionHasNoErrors()->assertRedirect($url);

        $service = app(MasterUniversityService::class);
        $new = $service->upsertDirectoryCollege(['name' => 'Institut Mitra Baru', 'acronym' => 'IMB']);
        $this->assertTrue($new['created']);
        $this->assertSame(37, $new['university']->weight_mentor);
        $this->assertSame(63, $new['university']->weight_lecturer);

        $resynced = $service->upsertDirectoryCollege(['name' => $existing->name]);
        $this->assertFalse($resynced['created']);
        $this->assertSame(45, EvaluationPolicy::for($existing->fresh())->weightMentor);
        $this->assertSame(55, EvaluationPolicy::for($existing->fresh())->weightLecturer);

        $this->get(route('admin.universities.edit', $existing))->assertOk()
            ->assertSeeText('Gunakan bobot bawaan')->assertSee('weightMentor = 37; updateLecturer()', false);
        $this->actingAs($campusAdmin)->get(route('university.profile.index'))->assertOk()
            ->assertSeeText('Gunakan bobot bawaan')->assertSee('weightMentor = 37; updateLecturer()', false);

        $mentorOnly = University::create(['name' => 'Institut Mentor']);
        $this->assertSame(100, EvaluationPolicy::for($mentorOnly)->weightMentor);
        $this->assertSame(0, EvaluationPolicy::for($mentorOnly)->weightLecturer);
    }
}
