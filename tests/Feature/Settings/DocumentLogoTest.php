<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\DocumentLogo;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Documents\DocumentSettingsResolver;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

class DocumentLogoTest extends TestCase
{
    use DocumentFixtures, RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function payload(array $override = []): array
    {
        return array_merge([
            'document' => 'sertifikat',
            'alt' => 'Logo Contoh',
            'height_px' => 40,
            'separator_before' => '0',
            'visible' => '1',
            'starts_on' => '',
            'ends_on' => '',
        ], $override);
    }

    public function test_tambah_logo_baru_tampil_di_sertifikat_belum_terbit(): void
    {
        Storage::fake('public');
        Carbon::setTestNow(Carbon::parse('2026-12-01'));

        $response = $this->actingAs($this->admin())->post(route('admin.system_settings.logo_kop.store'), $this->payload([
            'image' => UploadedFile::fake()->image('logo.png', 100, 100)->size(100),
        ]));

        $response->assertRedirect(route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'logo-kop']));

        $logo = DocumentLogo::where('alt', 'Logo Contoh')->firstOrFail();
        $this->assertSame('unggahan', $logo->source);
        $this->assertMatchesRegularExpression('#^document-logos/[0-9a-f-]{36}\.png$#', $logo->path);
        Storage::disk('public')->assertExists($logo->path);

        $visible = DocumentLogo::forDocument('sertifikat', Carbon::now());
        $this->assertTrue($visible->contains('id', $logo->id));
        $this->assertDatabaseHas('audit_logs', ['action' => 'DOCUMENT_LOGO_CREATE']);

        Carbon::setTestNow();
    }

    public function test_logo_dengan_tanggal_mulai_nanti_belum_tampil(): void
    {
        Storage::fake('public');
        Carbon::setTestNow(Carbon::parse('2026-12-01'));

        $this->actingAs($this->admin())->post(route('admin.system_settings.logo_kop.store'), $this->payload([
            'starts_on' => '2027-01-01',
            'image' => UploadedFile::fake()->image('logo.png', 100, 100)->size(100),
        ]))->assertRedirect();

        $logo = DocumentLogo::where('alt', 'Logo Contoh')->firstOrFail();

        $visible = DocumentLogo::forDocument('sertifikat', Carbon::now());
        $this->assertFalse($visible->contains('id', $logo->id));

        Carbon::setTestNow(Carbon::parse('2027-01-01'));
        $visibleLater = DocumentLogo::forDocument('sertifikat', Carbon::now());
        $this->assertTrue($visibleLater->contains('id', $logo->id));

        Carbon::setTestNow();
    }

    public function test_ubah_urutan_mengubah_urutan_di_sertifikat(): void
    {
        $admin = $this->admin();

        $first = DocumentLogo::where('document', 'sertifikat')->orderBy('sort')->first();
        $last = DocumentLogo::where('document', 'sertifikat')->orderBy('sort')->get()->last();

        $ids = DocumentLogo::where('document', 'sertifikat')->orderBy('sort')->pluck('id')->all();
        $reordered = array_values(array_merge([$last->id], array_diff($ids, [$last->id])));

        $this->actingAs($admin)->post(route('admin.system_settings.logo_kop.urutan'), [
            'document' => 'sertifikat',
            'ids' => $reordered,
        ])->assertRedirect();

        $afterOrder = DocumentLogo::where('document', 'sertifikat')->orderBy('sort')->pluck('id')->all();
        $this->assertSame($reordered, $afterOrder);
        $this->assertNotSame($first->id, $afterOrder[0]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'DOCUMENT_LOGO_REORDER']);
    }

    public function test_logo_bawaan_tidak_bisa_dihapus_hanya_disembunyikan(): void
    {
        $admin = $this->admin();
        $bawaan = DocumentLogo::where('source', 'bawaan')->first();

        $this->actingAs($admin)->delete(route('admin.system_settings.logo_kop.destroy', $bawaan))
            ->assertRedirect()
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('document_logos', ['id' => $bawaan->id]);

        $this->actingAs($admin)->put(route('admin.system_settings.logo_kop.update', $bawaan), $this->payload([
            'document' => $bawaan->document,
            'alt' => $bawaan->alt,
            'height_px' => $bawaan->height_px,
            'visible' => '0',
        ]))->assertRedirect();

        $this->assertFalse($bawaan->fresh()->visible);
    }

    public function test_sertifikat_terbit_tetap_memakai_logo_saat_terbit(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-20 10:00:00', 'Asia/Jakarta'));
        $placement = $this->makeCompletedPlacement();

        $resolver = app(DocumentSettingsResolver::class);
        $before = $resolver->forCertificate($placement);
        $countBefore = count($before->logos['sertifikat']);

        Carbon::setTestNow(Carbon::parse('2026-12-15 10:00:00', 'Asia/Jakarta'));

        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.system_settings.logo_kop.store'), $this->payload([
            'alt' => 'Logo Baru Setelah Terbit',
        ]))->assertRedirect();

        $after = $resolver->forCertificate($placement);
        $this->assertSame($countBefore, count($after->logos['sertifikat']));
        $this->assertFalse(collect($after->logos['sertifikat'])->contains('alt', 'Logo Baru Setelah Terbit'));

        Carbon::setTestNow();
    }

    public function test_perubahan_logo_tercatat_di_riwayat_tanpa_tombol_kembalikan(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.system_settings.logo_kop.store'), $this->payload([
            'image' => UploadedFile::fake()->image('logo.png', 100, 100)->size(100),
        ]))->assertRedirect();

        $revision = SystemSettingRevision::where('key', 'daftar.logo')->latest('id')->first();
        $this->assertNotNull($revision);
        $this->assertNotNull($revision->applied_at);

        $page = $this->actingAs($admin)->get(route('admin.system_settings.history'));
        $page->assertOk();
        $page->assertDontSee(route('admin.system_settings.revert', $revision->id), false);
    }

    public function test_hanya_super_admin_dapat_mengubah_logo(): void
    {
        $profile = AgencyProfile::create([
            'agency_name' => 'Dinas Contoh', 'government_name' => 'Pemerintah Contoh',
            'signee_name' => 'Contoh', 'signee_nip' => '0', 'signee_position' => 'Kepala', 'city' => 'Surabaya',
        ]);
        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $profile->id]);

        $this->actingAs($admin)->post(route('admin.system_settings.logo_kop.store'), $this->payload())
            ->assertForbidden();
    }

    public function test_halaman_logo_kop_menampilkan_pratinjau_dan_tautan_profil_instansi(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'logo-kop']));

        $response->assertOk();
        $response->assertSee('Logo kop');
        $response->assertSee(route('admin.agency_profile.edit'), false);
    }
}
