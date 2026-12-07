<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\User;
use App\Support\SiteIdentity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Markdown;
use Illuminate\Notifications\Messages\MailMessage;
use Tests\TestCase;

class SiteIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_name_palette_and_public_contact_use_versioned_system_settings(): void
    {
        $this->withoutVite()->get(route('login'))->assertOk()->assertSee('Portal Magang Dispusip');
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->post(route('admin.system_settings.store'), [
            'kategori' => 'identitas', 'bagian' => 'aplikasi', 'berlaku' => 'sekarang',
            'settings' => [SiteIdentity::NAME => 'Portal Pengalaman Kerja', SiteIdentity::COLOR => 'hijau'],
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->post(route('admin.system_settings.store'), [
            'kategori' => 'identitas', 'bagian' => 'instansi', 'berlaku' => 'sekarang',
            'settings' => [
                'identitas.kontak.alamat' => 'Alamat kantor baru',
                'identitas.kontak.telepon' => '(031) 000000',
                'identitas.kontak.email' => 'magang@example.test',
                'identitas.kontak.situs' => 'https://example.test/magang',
            ],
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        auth()->logout();
        $this->get('/')->assertOk()
            ->assertSee('Portal Pengalaman Kerja')
            ->assertSee('--color-blue-600: 4 120 87', false)
            ->assertSee('Alamat kantor baru')
            ->assertSee('mailto:magang@example.test', false);
        $this->get(route('login'))->assertOk()->assertSee('Portal Pengalaman Kerja');

        $mail = (new MailMessage)->line('Isi surel pengujian.');
        $renderer = app(Markdown::class);
        $this->assertStringContainsString('Portal Pengalaman Kerja', (string) $renderer->render('notifications::email', $mail->data()));
        $this->assertStringContainsString('Portal Pengalaman Kerja', (string) $renderer->renderText('notifications::email', $mail->data()));
    }

    public function test_the_existing_agency_profile_accepts_its_acronym(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Contoh']);
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->withoutVite()->actingAs($admin)->get(route('admin.agency_profile.edit', ['agency_id' => $agency->id]))
            ->assertOk()->assertSee('Singkatan Instansi');
        $this->put(route('admin.agency_profile.update'), [
            'agency_id' => $agency->id,
            'government_name' => 'Pemerintah Kota Contoh',
            'agency_name' => 'Dinas Contoh',
            'acronym' => 'Discontoh',
            'signee_name' => 'Pejabat Contoh',
            'signee_position' => 'Kepala Dinas',
            'city' => 'Contoh',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Discontoh', $agency->fresh()->acronym);
    }
}
