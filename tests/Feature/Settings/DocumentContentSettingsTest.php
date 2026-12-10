<?php

namespace Tests\Feature\Settings;

use App\Models\Signatory;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Isi sertifikat (transkrip, nilai angka), ukuran kertas, dan rincian halaman cek keaslian.
 */
class DocumentContentSettingsTest extends TestCase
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

    private function setSetting(string $key, mixed $value): void
    {
        DB::table('system_settings')->updateOrInsert(['key' => $key], [
            'value' => json_encode($value),
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        app(SystemSettings::class)->flush();
    }

    private function certificate(int $placementId)
    {
        return $this->actingAs($this->superAdmin())->get(route('admin.certificates.show', $placementId));
    }

    public function test_transkrip_bisa_disembunyikan(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        $this->setSetting('dokumen.sertifikat.tampil_transkrip', false);

        $this->certificate($placement->id)
            ->assertOk()
            ->assertDontSee('Lampiran Transkrip Nilai Magang');
    }

    public function test_kolom_nilai_angka_bisa_disembunyikan(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');

        $this->setSetting('dokumen.sertifikat.tampil_nilai_angka', false);

        $this->certificate($placement->id)
            ->assertOk()
            ->assertSee('Lampiran Transkrip Nilai Magang')
            ->assertDontSee('Skor Tertimbang')
            ->assertDontSee('Skor (0-100)');
    }

    public function test_kertas_f4_mengubah_ukuran_halaman(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        $this->setSetting('dokumen.kertas', 'F4');

        $this->certificate($placement->id)->assertOk()->assertSee('330mm');

    }

    public function test_kertas_f4_mengubah_ukuran_halaman_surat(): void
    {
        $this->setSetting('dokumen.kertas', 'F4');

        $application = $this->makeAcceptedApplication();
        $this->actingAs($this->superAdmin())
            ->get(route('admin.applications.letter', $application->id))
            ->assertOk()
            ->assertSee('215mm 330mm');
    }

    public function test_cetak_kolektif_memakai_ukuran_kertas_setiap_sertifikat_terbit(): void
    {
        $admin = $this->superAdmin();
        $a4 = $this->makeCompletedPlacement();
        $this->actingAs($admin)->get(route('admin.certificates.show', $a4->id))->assertOk();

        $this->setSetting('dokumen.kertas', 'F4');
        $f4 = $this->makeCompletedPlacement(sequence: 2);
        $this->get(route('admin.certificates.show', $f4->id))->assertOk();
        $this->setSetting('dokumen.kertas', 'A4');

        $response = $this->get(route('admin.certificates.batchPrint'))
            ->assertOk()
            ->assertSee('size: A4 landscape;')
            ->assertSee('@page certificate-f4')
            ->assertSee('size: 330mm 215mm;');

        $document = new \DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $xpath = new \DOMXPath($document);
        $f4Sheets = $xpath->query('//*[@class="certificate-paper-f4"]//*[contains(@class, "certificate-sheet")]');
        $this->assertCount(2, $f4Sheets);
        $this->assertStringContainsString('Peserta Contoh 2', $f4Sheets->item(0)->textContent);
        $this->assertCount(2, $xpath->query('//*[contains(@class, "certificate-sheet") and not(ancestor::*[@class="certificate-paper-f4"])]'));
    }

    public function test_cek_keaslian_ringkas_tanpa_nim_dan_nilai(): void
    {
        $this->makeCompletedPlacement('mentor_only');
        $this->setSetting('dokumen.cek_keaslian.rincian', 'ringkas');

        $certificate = $this->get(route('verify.certificate', self::GOLDEN_CERTIFICATE_HASH));
        $certificate->assertOk()
            ->assertSee('PESERTA CONTOH SATU')
            ->assertDontSee('0000000001')
            ->assertDontSee('Nilai Akhir');
    }

    public function test_cek_keaslian_surat_ringkas_tanpa_nim(): void
    {
        $this->makeAcceptedApplication();
        $this->setSetting('dokumen.cek_keaslian.rincian', 'ringkas');

        $this->get(route('verify.letter', self::GOLDEN_LETTER_TOKEN))
            ->assertOk()
            ->assertSee('Peserta Contoh Satu')
            ->assertDontSee('0000000001');
    }

    public function test_cek_keaslian_sertifikat_mengikuti_pejabat_dan_mode_pusat(): void
    {
        $this->makeCompletedPlacement('mentor_only');
        Signatory::create([
            'name' => 'Pejabat Pusat Contoh',
            'position' => 'Kepala Dinas Contoh',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
        ]);
        $this->setSetting('dokumen.pengesahan.sertifikat', 'basah');

        $this->get(route('verify.certificate', self::GOLDEN_CERTIFICATE_HASH))
            ->assertOk()
            ->assertSee('Pejabat Pusat Contoh')
            ->assertSee('Tanda tangan dan stempel basah')
            ->assertDontSee('BSrE');
    }

    public function test_dokumen_terbit_mengikuti_isi_saat_terbit(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');

        // Render pertama membekukan salinan (isi bawaan: transkrip tampil).
        $this->certificate($placement->id)->assertOk()->assertSee('Lampiran Transkrip Nilai Magang');

        $this->setSetting('dokumen.sertifikat.tampil_transkrip', false);
        $this->setSetting('dokumen.kertas', 'F4');
        $this->setSetting('dokumen.cek_keaslian.rincian', 'ringkas');

        $this->certificate($placement->id)
            ->assertOk()
            ->assertSee('Lampiran Transkrip Nilai Magang')
            ->assertDontSee('330mm');

        $this->get(route('verify.certificate', self::GOLDEN_CERTIFICATE_HASH))
            ->assertOk()
            ->assertSee('0000000001');
    }
}
