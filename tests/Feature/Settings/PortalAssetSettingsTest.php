<?php

namespace Tests\Feature\Settings;

use App\Models\PortalAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalAssetSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_replace_portal_media_and_restore_the_original(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'super_admin']);
        $settings = route('admin.system_settings.show', ['identitas', 'media']);
        $favicon = route('admin.system_settings.portal_assets.store', 'favicon');
        $logo = route('admin.system_settings.portal_assets.store', 'logo-pemkot');

        $this->get('/')->assertOk()->assertSee('favicon-32x32.png');
        $this->actingAs($admin)->get($settings)->assertOk()->assertSee('Logo dan favicon');
        $this->post($favicon, ['file' => UploadedFile::fake()->image('icon.png', 24, 32)])
            ->assertSessionHasErrors('file');
        $png = UploadedFile::fake()->image('icon.png', 32, 32);
        $this->post($favicon, ['file' => new UploadedFile($png->getPathname(), 'icon.html', 'text/html', test: true)])
            ->assertRedirect($settings)->assertSessionHasNoErrors();
        $this->post($logo, ['file' => UploadedFile::fake()->image('logo.png', 70, 45)])
            ->assertRedirect($settings)->assertSessionHasNoErrors();

        $file = PortalAsset::findOrFail('favicon')->file_path;
        $url = route('portal-assets.image', ['favicon', basename($file)], false);
        $this->assertStringEndsWith('.png', $file);
        Storage::disk('local')->assertExists($file);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get('/')->assertOk()->assertSee($url)
            ->assertSee('/aset-portal/logo-pemkot/')
            ->assertDontSee('favicon-32x32.png');

        $this->delete(route('admin.system_settings.portal_assets.destroy', 'favicon'))->assertRedirect($settings);
        $this->get($url)->assertNotFound();
        $this->get('/')->assertOk()->assertSee('favicon-32x32.png');
    }

    public function test_guide_download_resolves_only_the_authenticated_role(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'super_admin']);
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $store = route('admin.system_settings.portal_assets.store', 'panduan-mentor');
        $preview = route('admin.system_settings.portal_assets.guide', 'panduan-mentor');
        $guide = route('portal-assets.guide');
        $file = UploadedFile::fake()->createWithContent('panduan.pdf', "%PDF-1.4\nPanduan mentor\n%%EOF");

        $this->get($guide)->assertRedirect(route('login'));
        $this->actingAs($mentor)->post($store, ['file' => $file])->assertForbidden();
        $this->actingAs($admin)->post($store, ['file' => $file])
            ->assertRedirect(route('admin.system_settings.show', ['identitas', 'panduan']))->assertSessionHasNoErrors();
        $this->get($preview)->assertDownload('panduan-mentor.pdf');

        $this->actingAs($student)->get($guide)->assertNotFound();
        $this->get($preview)->assertForbidden();
        $this->actingAs($mentor)->get($guide)->assertDownload('panduan-mentor.pdf')->assertHeader('Content-Type', 'application/pdf');
        $this->get(route('profile.edit'))->assertOk()->assertSee('Bantuan dan panduan');
    }
}
