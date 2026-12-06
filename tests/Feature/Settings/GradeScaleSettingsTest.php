<?php

namespace Tests\Feature\Settings;

use App\Models\Certificate;
use App\Models\User;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\Settings\SystemSettings;
use App\Support\Grade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

class GradeScaleSettingsTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    public function test_custom_predicates_apply_at_grading_and_are_preserved_after_changes(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $legacy = $this->makeCompletedPlacement()->evaluation;
        $this->actingAs($admin)->post(route('admin.system_settings.store'), [
            'kategori' => 'penilaian',
            'bagian' => 'predikat',
            'berlaku' => 'sekarang',
            'settings' => ['penilaian.predikat.a' => 'Unggul Akademik'],
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame('Dengan Pujian (Sangat Memuaskan)', $legacy->predikat);
        $new = $this->makeCompletedPlacement(sequence: 2)->evaluation;
        $new->forceFill(['grade' => null, 'final_score' => null]);
        $new->recordFinalScore(94);
        $new->save();

        app(SystemSettings::class)->save(['penilaian.predikat.a' => 'Predikat Pengganti'], $admin);
        $this->assertSame('Unggul Akademik', $new->fresh()->predikat);
    }

    public function test_super_admin_can_review_and_save_a_strictly_descending_scale(): void
    {
        $url = route('admin.system_settings.show', ['category' => 'penilaian', 'section' => 'huruf-mutu']);
        $admin = User::factory()->create(['role' => 'super_admin']);
        $payload = [
            'kategori' => 'penilaian',
            'bagian' => 'huruf-mutu',
            'berlaku' => 'sekarang',
            'expected' => [Grade::SETTING_KEY => '85, 75, 65, 55, 40'],
        ];
        $this->actingAs($admin)->get($url)
            ->assertOk()
            ->assertSeeText('Batas minimum huruf mutu');

        $this->post(route('admin.system_settings.store'), $payload + [
            'settings' => [Grade::SETTING_KEY => '85, 85, 65, 55, 40'],
        ])->assertSessionHasErrors('settings.'.Grade::SETTING_KEY);

        $changes = $payload + ['settings' => [Grade::SETTING_KEY => '90, 85, 70, 60, 50']];
        $this->post(route('admin.system_settings.review'), $changes)
            ->assertOk()
            ->assertSeeText('lembar penilaian belum memiliki nilai akhir tersimpan');
        $this->assertSame('A', Grade::letter(89.99));

        $this->post(route('admin.system_settings.store'), $changes)->assertRedirect($url);
        $this->assertSame('A', Grade::letter(90));
        $this->assertSame('AB', Grade::letter(89.99));
        $this->assertSame('E', Grade::letter(49.99));
    }

    public function test_certificate_uses_the_scale_applied_at_final_grading(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $settings = app(SystemSettings::class);
        $settings->save([Grade::SETTING_KEY => '90, 85, 70, 60, 50'], $admin);

        $placement = Certificate::withoutEvents(fn () => $this->makeCompletedPlacement());
        $certificate = $placement->certificate;
        $certificate->update(['approval_status' => 'waiting_approval']);
        $evaluation = $placement->evaluation;
        $evaluation->recordFinalScore(88);
        $evaluation->save();
        $this->assertSame('AB', $evaluation->fresh()->grade_calculated);

        $settings->save([Grade::SETTING_KEY => '95, 91, 80, 70, 60'], $admin);
        $this->assertSame('B', Grade::letter(88));
        $evaluation->refresh();
        $evaluation->recordFinalScore(88);
        $evaluation->save();
        $this->assertSame('AB', $evaluation->fresh()->grade_calculated);

        $certificate->update(['approval_status' => 'approved']);
        $resolver = app(DocumentSettingsResolver::class);
        $this->assertSame('90, 85, 70, 60, 50', $resolver->forCertificate($placement->fresh())->gradeScale);

        $this->actingAs($admin)->get(route('admin.certificates.show', $placement->id))
            ->assertOk()
            ->assertSeeText('A (≥ 90)')
            ->assertDontSeeText('A (≥ 95)');
        $this->get(route('verify.certificate', self::GOLDEN_CERTIFICATE_HASH))
            ->assertOk()
            ->assertSeeText('88 (Predikat: AB)');

        $certificate->update(['approval_status' => 'revision']);
        $this->post(route('admin.certificates.updateRevision', $placement->id), [
            'student_name' => 'Peserta Contoh Satu',
            'nim' => '0000000001',
            'universitas' => 'Universitas Contoh',
            'jurusan' => 'Manajemen',
            'start_date' => '2026-08-10',
            'end_date' => '2026-10-10',
            'nilai_disiplin' => 89,
            'nilai_kinerja' => 89,
            'nilai_laporan' => 89,
            'action' => 'save_draft',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        $revised = $evaluation->fresh();
        $this->assertEquals(89, $revised->final_score);
        $this->assertSame('AB', $revised->grade_calculated);
        $this->assertSame('90, 85, 70, 60, 50', $revised->grade_scale);
    }

    public function test_new_default_scale_certificate_lists_all_letters_in_the_transcript(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $placement = Certificate::withoutEvents(fn () => $this->makeCompletedPlacement());
        $certificate = $placement->certificate;
        $certificate->update(['approval_status' => 'waiting_approval']);
        $evaluation = $placement->evaluation;
        $evaluation->recordFinalScore(82);
        $evaluation->save();
        $certificate->update(['approval_status' => 'approved']);

        $this->actingAs($admin)->get(route('admin.certificates.show', $placement->id))
            ->assertOk()
            ->assertSeeText('Grade AB')
            ->assertSeeText('AB (75–84,99)')
            ->assertSeeText('E (< 40)')
            ->assertDontSeeText('A (85 - 100)');
    }

    public function test_mentor_dashboard_keeps_the_applied_scale_for_old_scores(): void
    {
        $placement = $this->makeCompletedPlacement();
        $mentor = User::factory()->create([
            'role' => 'mentor',
            'agency_profile_id' => $placement->application->unit->agency_profile_id,
        ]);
        $placement->update(['mentor_id' => $mentor->id]);
        app(SystemSettings::class)->save(
            [Grade::SETTING_KEY => '95, 90, 70, 60, 50'],
            User::factory()->create(['role' => 'super_admin']),
        );

        $this->actingAs($mentor)->get(route('mentor.dashboard', ['tab' => 'completed']))
            ->assertOk()
            ->assertSeeText('92 (A)')
            ->assertDontSeeText('92 (AB)');
    }
}
