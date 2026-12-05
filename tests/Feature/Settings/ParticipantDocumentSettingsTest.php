<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Support\ParticipantDocumentPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipantDocumentSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_and_university_forms_control_separate_upload_policies(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        $school = new ParticipantDocumentPolicy(true);
        $college = new ParticipantDocumentPolicy(false);

        foreach (['siswa' => $school, 'mahasiswa' => $college] as $track => $policy) {
            $page = $this->get('/admin/pengaturan-sistem/pendaftaran/berkas-'.$track)->assertOk();
            foreach (array_keys(ParticipantDocumentPolicy::DOCUMENTS) as $field) {
                $page->assertSee("settings[pendaftaran.berkas.{$track}.{$field}.wajib]", false);
                $this->assertTrue($policy->required($field));
                $this->assertSame($field === 'id_card' ? '.pdf,.jpg,.jpeg,.png' : '.pdf', $policy->accept($field));
                $this->assertSame(min(2048, ParticipantDocumentPolicy::serverLimitKb()), $policy->maxKb($field));
            }
        }

        $this->post(route('admin.system_settings.store'), [
            'settings' => [
                'pendaftaran.berkas.siswa.cv.wajib' => '0',
                'pendaftaran.berkas.siswa.cv.format' => 'jpg,jpeg,png',
                'pendaftaran.berkas.siswa.cv.maks_mb' => '1',
            ],
            'berlaku' => 'sekarang',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertFalse($school->required('cv'));
        $this->assertSame('.jpg,.jpeg,.png', $school->accept('cv'));
        $this->assertSame('JPG atau PNG', $school->formatLabel('cv'));
        $this->assertSame('nullable|file|mimes:jpg,jpeg,png|max:'.$school->maxKb('cv'), $school->rule('cv', false));
        $this->assertSame(min(1024, ParticipantDocumentPolicy::serverLimitKb()), $school->maxKb('cv'));
        $this->assertTrue($college->required('cv'));
        $this->assertSame('.pdf', $college->accept('cv'));
        $this->assertTrue($school->required('proposal_kampus'));
    }

    public function test_admin_cannot_save_an_unsupported_format_or_size(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        $this->post(route('admin.system_settings.store'), [
            'settings' => [
                'pendaftaran.berkas.mahasiswa.proposal_kampus.format' => 'html',
                'pendaftaran.berkas.mahasiswa.proposal_kampus.maks_mb' => '0',
            ],
            'berlaku' => 'sekarang',
        ])->assertSessionHasErrors([
            'settings.pendaftaran.berkas.mahasiswa.proposal_kampus.format',
            'settings.pendaftaran.berkas.mahasiswa.proposal_kampus.maks_mb',
        ]);
        $this->assertDatabaseCount('system_setting_revisions', 0);
    }
}
