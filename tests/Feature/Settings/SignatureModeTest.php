<?php

namespace Tests\Feature\Settings;

use App\Models\DocumentSnapshot;
use App\Models\Placement;
use App\Models\Signatory;
use App\Models\User;
use App\Services\Documents\DocumentSettings;
use App\Services\Documents\SignatureImageStore;
use App\Services\Settings\SystemSettings;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Mode pengesahan (TTE ber-QR, tanda tangan basah, gabungan) pada sertifikat, transkrip, dan surat,
 * serta pejabat aktif yang menggantikan nama penandatangan pada dokumen yang belum terbit.
 */
class SignatureModeTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    private const TTE_FOOTER = 'Telah disahkan dan terverifikasi secara elektronik melalui Tanda Tangan Elektronik (TTE) pada lembar utama.';

    private const WET_FOOTER = 'Telah disahkan dengan tanda tangan dan stempel pejabat pada lembar utama.';

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate');
        $this->resetIdSequences();
        $this->withoutVite();
        URL::forceRootUrl('http://localhost');
        config(['app.url' => 'http://localhost', 'app.public_url' => '']);
        Carbon::setTestNow(Carbon::parse('2026-11-30 10:00:00', 'Asia/Jakarta'));
        Storage::fake('local');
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

    private function signatory(): Signatory
    {
        $store = app(SignatureImageStore::class);

        return Signatory::create([
            'name' => 'Pejabat Rekaan, S.Sos.',
            'position' => 'Kepala Bidang Contoh',
            'rank' => 'Penata Contoh',
            'nip' => '00000000 000000 0 111',
            'mandate_text' => 'a.n. Kepala Dinas Contoh',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'signature_path' => $store->store(UploadedFile::fake()->image('ttd.png', 60, 30), 'tanda-tangan'),
            'stamp_path' => $store->store(UploadedFile::fake()->image('stempel.png', 40, 40), 'stempel'),
        ]);
    }

    /** Sertifikat yang salinannya belum dibuat: dibaca dengan pengaturan saat ini. */
    private function unissuedPlacement()
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        DocumentSnapshot::query()->delete();

        return $placement;
    }

    private function unissuedApplication()
    {
        $application = $this->makeAcceptedApplication();
        DocumentSnapshot::query()->delete();

        return $application;
    }

    private function viewCertificate($placement)
    {
        $response = $this->actingAs($this->superAdmin())->get(route('admin.certificates.show', $placement->id));
        $response->assertOk();

        return $response;
    }

    private function viewLetter($application)
    {
        $response = $this->actingAs($this->superAdmin())->get(route('admin.applications.letter', $application->id));
        $response->assertOk();

        return $response;
    }

    public function test_mode_bawaan_tetap_kotak_tte(): void
    {
        $response = $this->viewCertificate($this->makeCompletedPlacement('mentor_only'));

        $response->assertSee('Ditandatangani secara elektronik oleh:');
        $response->assertSee('aria-label="QR Verifikasi Sertifikat"', false);
        $this->assertSame(
            $this->normalizeHtml(file_get_contents(base_path('tests/Fixtures/golden/sertifikat_mentor_only.html'))),
            $this->normalizeHtml($response->getContent())
        );
    }

    public function test_mode_bawaan_surat_tetap_kotak_tte_dan_kaki_bsre(): void
    {
        $letter = $this->viewLetter($this->makeAcceptedApplication());
        $letter->assertSee('diterbitkan BSrE');
        $this->assertSame(
            $this->normalizeHtml(file_get_contents(base_path('tests/Fixtures/golden/surat_perorangan.html'))),
            $this->normalizeHtml($letter->getContent())
        );
    }

    public function test_mode_basah_menampilkan_gambar_tanda_tangan_dan_stempel_tanpa_qr(): void
    {
        $this->signatory();
        $this->setSetting('dokumen.pengesahan.sertifikat', 'basah');

        $response = $this->viewCertificate($this->unissuedPlacement());

        $response->assertSee('data-signature-mode="basah"', false);
        $response->assertSee('data:image/png;base64', false);
        $response->assertSee('alt="Stempel"', false);
        $response->assertSee('alt="Tanda tangan"', false);
        $response->assertSee('Pejabat Rekaan, S.Sos.');
        $response->assertSee('a.n. Kepala Dinas Contoh');
        $response->assertDontSee('Ditandatangani secara elektronik');
        $response->assertDontSee('aria-label="QR Verifikasi Sertifikat"', false);
        $response->assertDontSee('QR Cek Keaslian', false);
    }

    public function test_mode_gabungan_menampilkan_qr_kecil_dan_stempel(): void
    {
        $this->signatory();
        $this->setSetting('dokumen.pengesahan.sertifikat', 'gabungan');

        $response = $this->viewCertificate($this->unissuedPlacement());

        $response->assertSee('data-signature-mode="gabungan"', false);
        $response->assertSee('alt="Stempel"', false);
        $response->assertSee('aria-label="QR Cek Keaslian"', false);
        $response->assertSee('width: 48px; height: 48px;', false);
        $response->assertSee('Cek keaslian:');
        $response->assertDontSee('Ditandatangani secara elektronik');
    }

    public function test_surat_mode_gabungan_menampilkan_qr_kecil_dan_stempel(): void
    {
        $this->signatory();
        $this->setSetting('dokumen.pengesahan.surat', 'gabungan');
        $letter = $this->viewLetter($this->unissuedApplication());

        $letter->assertSee('data-signature-mode="gabungan"', false);
        $letter->assertSee('aria-label="QR Cek Keaslian"', false);
        $letter->assertSee('alt="Stempel"', false);
        $letter->assertDontSee('diterbitkan BSrE');
    }

    public function test_surat_mode_basah_tanpa_kaki_bsre(): void
    {
        $this->signatory();
        $this->setSetting('dokumen.pengesahan.surat', 'basah');

        $response = $this->viewLetter($this->unissuedApplication());

        $response->assertSee('data-signature-mode="basah"', false);
        $response->assertSee('data:image/png;base64', false);
        $response->assertSee('Pejabat Rekaan, S.Sos.');
        $response->assertDontSee('diterbitkan BSrE');
        $response->assertDontSee('Ditandatangani Elektronik');
        $response->assertDontSee('aria-label="QR Cek Keaslian"', false);
    }

    public function test_kaki_transkrip_menyesuaikan_mode(): void
    {
        $default = $this->viewCertificate($this->makeCompletedPlacement('mentor_only'));
        $default->assertSee(self::TTE_FOOTER);
        $default->assertDontSee(self::WET_FOOTER);

        DocumentSnapshot::query()->delete();
        $this->setSetting('dokumen.pengesahan.sertifikat', 'basah');

        $wet = $this->viewCertificate(Placement::first());
        $wet->assertSee(self::WET_FOOTER);
        $wet->assertDontSee(self::TTE_FOOTER);
    }

    public function test_sertifikat_terbit_sebelum_mode_diubah_tetap_tte(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        $this->viewCertificate($placement);

        $this->signatory();
        $this->setSetting('dokumen.pengesahan.sertifikat', 'basah');

        $response = $this->viewCertificate($placement);

        $response->assertSee('Ditandatangani secara elektronik oleh:');
        $response->assertSee(self::TTE_FOOTER);
        $response->assertDontSee('data-signature-mode="basah"', false);
        $response->assertDontSee('Pejabat Rekaan, S.Sos.');
    }

    public function test_pejabat_aktif_menggantikan_nama_di_kotak_tte_sertifikat(): void
    {
        $this->signatory();

        $response = $this->viewCertificate($this->unissuedPlacement());

        $response->assertSee('Ditandatangani secara elektronik oleh:');
        $response->assertSee('Pejabat Rekaan, S.Sos.');
        $response->assertSee('Kepala Bidang Contoh');
        $response->assertSee('NIP. 00000000 000000 0 111');
        $response->assertSee('a.n. Kepala Dinas Contoh');
        $response->assertDontSee('Dra. NOVELIJA, SH');
    }

    public function test_pejabat_aktif_menggantikan_nama_di_kotak_tte_surat(): void
    {
        $this->signatory();

        $response = $this->viewLetter($this->unissuedApplication());
        $response->assertSee('Surat ini Ditandatangani Elektronik Oleh :');
        $response->assertSee('Pejabat Rekaan, S.Sos.');
        $response->assertSee('Penata Contoh');
        $response->assertSee('NIP. 00000000 000000 0 111');
        $response->assertDontSee('Pembina Utama Muda / IV/c');
        $response->assertDontSee('Penandatangan Contoh, S.H., M.Si.');
    }

    public function test_surat_terbit_tetap_memakai_penandatangan_salinan(): void
    {
        $application = $this->makeAcceptedApplication();
        $this->viewLetter($application);

        $this->signatory();

        $response = $this->viewLetter($application);
        $response->assertSee('Penandatangan Contoh, S.H., M.Si.');
        $response->assertSee('Pembina Utama Muda / IV/c');
        $response->assertDontSee('Pejabat Rekaan, S.Sos.');
    }

    public function test_salinan_tanpa_kunci_teks_memakai_teks_bawaan(): void
    {
        $settings = DocumentSettings::fromArray([
            'mode' => 'tte_qr',
            'texts' => ['dokumen.redaksi.sertifikat_judul' => 'PIAGAM'],
        ]);

        $this->assertSame('PIAGAM', $settings->texts['dokumen.redaksi.sertifikat_judul']);
        $this->assertArrayHasKey('dokumen.redaksi.sertifikat_narasi', $settings->texts);
        $this->assertArrayHasKey('dokumen.redaksi.surat_penutup', $settings->texts);

        $empty = DocumentSettings::fromArray(['mode' => 'basah']);
        $this->assertArrayHasKey('dokumen.redaksi.surat_pembuka', $empty->texts);
    }

    public function test_mode_tidak_dikenal_diperlakukan_sebagai_tte(): void
    {
        $this->assertSame('tte_qr', DocumentSettings::fromArray(['mode' => 'aneh'])->signatureMode());
        $this->assertSame('basah', DocumentSettings::fromArray(['mode' => 'basah'])->signatureMode());
    }

    public function test_pejabat_plt_mendapat_awalan_plt_pada_jabatan(): void
    {
        $settings = DocumentSettings::fromArray([
            'signatory' => ['name' => 'Pejabat Rekaan', 'position' => 'Kepala Dinas Contoh', 'rank' => '', 'nip' => null, 'is_acting' => true],
        ]);

        $signer = $settings->signer(['name' => 'Lama', 'position' => 'Lama', 'rank' => 'Lama', 'nip' => 'Lama', 'mandate' => null]);

        $this->assertSame('Plt. Kepala Dinas Contoh', $signer['position']);
        $this->assertNull($signer['rank']);
        $this->assertNull($signer['nip']);
        $this->assertTrue($signer['from_signatory']);
    }
}
