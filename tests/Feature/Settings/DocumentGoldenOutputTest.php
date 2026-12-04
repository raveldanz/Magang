<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Tes pembanding: keluaran HTML dokumen resmi dengan pengaturan bawaan harus
 * identik dengan hasil rekaman di tests/Fixtures/golden.
 * Rekam ulang (hanya bila perubahan dokumen disengaja): GOLDEN_RECORD=1 php artisan test --filter=DocumentGoldenOutputTest
 */
class DocumentGoldenOutputTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate');
        $this->resetIdSequences();
        // Nama berkas Vite ber-hash berubah tiap build; keluaran dokumen tidak bergantung padanya.
        $this->withoutVite();
        // Alamat dasar tautan dan QR tidak boleh bergantung pada APP_URL/APP_PUBLIC_URL di .env mesin yang menjalankan tes.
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

    private function assertGolden(string $name, string $html): void
    {
        $path = base_path('tests/Fixtures/golden/'.$name.'.html');

        if (getenv('GOLDEN_RECORD') === '1') {
            file_put_contents($path, $html);
            $this->markTestIncomplete("Direkam: {$name}");
        }

        $this->assertFileExists($path, 'Berkas golden belum direkam.');
        $this->assertSame(
            $this->normalizeHtml(file_get_contents($path)),
            $this->normalizeHtml($html),
            "Keluaran dokumen {$name} berbeda dari golden."
        );
    }

    public function test_sertifikat_skema_mentor_saja_sama_dengan_golden(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');

        $response = $this->actingAs($this->superAdmin())->get(route('admin.certificates.show', $placement->id));

        $response->assertOk();
        $response->assertSee('Ditandatangani secara elektronik oleh:');
        $this->assertGolden('sertifikat_mentor_only', $response->getContent());
    }

    public function test_sertifikat_skema_dpl_sama_dengan_golden(): void
    {
        $placement = $this->makeCompletedPlacement('dual_evaluation');

        $response = $this->actingAs($this->superAdmin())->get(route('admin.certificates.show', $placement->id));

        $response->assertOk();
        $response->assertSee('Penilaian Akademik Pembimbing');
        $this->assertGolden('sertifikat_dpl', $response->getContent());
    }

    public function test_surat_penerimaan_perorangan_sama_dengan_golden(): void
    {
        $application = $this->makeAcceptedApplication();

        $response = $this->actingAs($this->superAdmin())->get(route('admin.applications.letter', $application->id));

        $response->assertOk();
        $this->assertGolden('surat_perorangan', $response->getContent());
    }

    public function test_surat_penerimaan_kelompok_sama_dengan_golden(): void
    {
        $application = $this->makeAcceptedApplication(group: true);

        $response = $this->actingAs($this->superAdmin())->get(route('admin.applications.letter', $application->id));

        $response->assertOk();
        $response->assertSee('Peserta Contoh Dua');
        $this->assertGolden('surat_kelompok', $response->getContent());
    }

    public function test_halaman_cek_sertifikat_sama_dengan_golden(): void
    {
        $this->makeCompletedPlacement('mentor_only');

        $response = $this->get(route('verify.certificate', self::GOLDEN_CERTIFICATE_HASH));

        $response->assertOk();
        $this->assertGolden('cek_sertifikat', $response->getContent());
    }

    public function test_halaman_cek_surat_sama_dengan_golden(): void
    {
        $this->makeAcceptedApplication();

        $response = $this->get(route('verify.letter', self::GOLDEN_LETTER_TOKEN));

        $response->assertOk();
        $this->assertGolden('cek_surat', $response->getContent());
    }

    public function test_cetak_kolektif_sama_dengan_golden(): void
    {
        $this->makeCompletedPlacement('mentor_only');

        $response = $this->actingAs($this->superAdmin())->get(route('admin.certificates.batchPrint'));

        $response->assertOk();
        $this->assertGolden('cetak_kolektif', $response->getContent());
    }
}
