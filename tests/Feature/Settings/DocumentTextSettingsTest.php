<?php

namespace Tests\Feature\Settings;

use App\Models\DocumentLogo;
use App\Models\DocumentSnapshot;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Sertifikat dan surat membaca pengaturan dokumen (judul, narasi, narahubung, logo) untuk
 * dokumen yang belum terbit salinannya; dokumen yang sudah terbit tetap memakai salinannya
 * (dicakup oleh DocumentSnapshotTest/DocumentGoldenOutputTest).
 */
class DocumentTextSettingsTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate');
        $this->withoutVite();
        URL::forceRootUrl('http://localhost');
        config(['app.url' => 'http://localhost', 'app.public_url' => '']);
        Carbon::setTestNow(Carbon::parse('2026-11-30 10:00:00', 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function superAdmin(): User
    {
        return User::factory()->create([
            'role' => 'super_admin',
            'agency_profile_id' => null,
            'unit_id' => null,
        ]);
    }

    private function setSetting(string $key, string $value): void
    {
        DB::table('system_settings')->insert([
            'key' => $key,
            'value' => json_encode($value),
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        app(SystemSettings::class)->flush();
    }

    public function test_judul_dan_narasi_sertifikat_mengikuti_pengaturan_untuk_dokumen_belum_terbit(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        // Sertifikat belum diterbitkan (belum ada rekaman Certificate), jadi belum ada salinan.
        $placement->certificate()->delete();
        DocumentSnapshot::query()->delete();

        $this->setSetting('dokumen.redaksi.sertifikat_judul', 'PIAGAM');
        $this->setSetting('dokumen.redaksi.sertifikat_subjudul', 'PENGHARGAAN');
        $this->setSetting('dokumen.redaksi.sertifikat_narasi', "Baris pertama narasi contoh\nBaris kedua narasi contoh");

        $response = $this->actingAs($this->superAdmin())->get(route('admin.certificates.show', $placement->id));

        $response->assertOk();
        $response->assertSee('PIAGAM');
        $response->assertSee('PENGHARGAAN');
        $response->assertSee('Baris pertama narasi contoh');
        $response->assertSee('Baris kedua narasi contoh');
        $this->assertDoesNotMatchRegularExpression('/<h1[^>]*>\s*SERTIFIKAT\s*<\/h1>/', $response->getContent());
        $response->assertDontSee('Atas partisipasinya dalam mengikuti kerja magang');
    }

    public function test_narahubung_surat_mengikuti_pengaturan(): void
    {
        $application = $this->makeAcceptedApplication();
        // Salinan dibuat saat surat terbit; hapus agar surat diperlakukan belum terbit.
        DocumentSnapshot::query()->delete();

        $this->setSetting('dokumen.surat.narahubung', 'Ibu Contoh');

        $response = $this->actingAs($this->superAdmin())->get(route('admin.applications.letter', $application->id));

        $response->assertOk();
        $response->assertSee('Ibu Contoh');
        $response->assertDontSee('Pak Nanang');
    }

    public function test_logo_tersembunyi_tidak_tampil_dan_urutan_mengikuti_sort(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        $placement->certificate()->delete();
        DocumentSnapshot::query()->delete();

        DocumentLogo::query()->update(['visible' => false]);

        DocumentLogo::create([
            'document' => 'sertifikat',
            'source' => 'unggahan',
            'path' => 'document-logos/contoh-urutan.png',
            'alt' => 'Logo Urutan Pertama',
            'height_px' => 40,
            'sort' => 0,
            'visible' => true,
        ]);

        DocumentLogo::create([
            'document' => 'sertifikat',
            'source' => 'unggahan',
            'path' => 'document-logos/contoh-kedua.png',
            'alt' => 'Logo Urutan Kedua',
            'height_px' => 40,
            'sort' => 1,
            'visible' => true,
        ]);

        $response = $this->actingAs($this->superAdmin())->get(route('admin.certificates.show', $placement->id));

        $response->assertOk();
        $html = $response->getContent();

        $response->assertDontSee('alt="Pemerintah Kota Surabaya"', false);
        $response->assertDontSee('alt="Dispusip Kota Surabaya"', false);

        $posFirst = strpos($html, 'Logo Urutan Pertama');
        $posSecond = strpos($html, 'Logo Urutan Kedua');

        $this->assertNotFalse($posFirst);
        $this->assertNotFalse($posSecond);
        $this->assertLessThan($posSecond, $posFirst);
    }
}
