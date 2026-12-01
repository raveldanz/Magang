<?php

namespace Tests\Feature\Settings;

use App\Models\DocumentSnapshot;
use App\Models\Placement;
use App\Models\Signatory;
use App\Services\Documents\DocumentSettings;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\Documents\TemplateRenderer;
use App\Services\Settings\SystemSettings;
use App\Settings\ReadinessChecker;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

class DocumentHardeningTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function signatory(array $attributes = []): Signatory
    {
        return Signatory::create($attributes + [
            'name' => 'Pejabat Contoh',
            'position' => 'Kepala Dinas',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'ends_on' => null,
        ]);
    }

    private function setSetting(string $key, mixed $value): void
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

    public function test_peringatan_gambar_ttd_belum_ada_untuk_mode_basah(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-01'));
        $this->setSetting('dokumen.pengesahan.sertifikat', 'basah');
        $this->signatory();

        $warnings = app(ReadinessChecker::class)->warnings();

        $this->assertTrue(collect($warnings)->contains(fn ($w) => str_contains($w['message'], 'belum punya gambar')));
    }

    public function test_peringatan_tidak_ada_pejabat_aktif_setelah_masa_tugas_berakhir(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-01'));
        $this->signatory(['ends_on' => '2026-11-15']);

        $warnings = app(ReadinessChecker::class)->warnings();

        $this->assertTrue(collect($warnings)->contains(fn ($w) => str_contains($w['message'], 'Tidak ada pejabat aktif')));
    }

    public function test_pejabat_berakhir_tanpa_peringatan_bila_ada_penerus_tumpang_tindih(): void
    {
        $today = Carbon::parse('2026-12-01 15:30:00');
        Carbon::setTestNow($today);

        $this->signatory(['ends_on' => '2026-12-20']);
        // Plt yang sudah bertugas dan masih berlaku sesudah pejabat pertama berakhir.
        $this->signatory([
            'name' => 'Pejabat Pelaksana Tugas',
            'is_acting' => true,
            'starts_on' => '2026-11-01',
            'ends_on' => '2027-02-28',
        ]);

        $warnings = app(ReadinessChecker::class)->warnings();

        $this->assertFalse(collect($warnings)->contains(fn ($w) => str_contains($w['message'], 'hampir berakhir')));
        // Pemeriksaan tidak boleh memajukan waktu uji (startOfDay pada salinan).
        $this->assertSame('15:30:00', Carbon::now()->format('H:i:s'));
    }

    public function test_salinan_menyimpan_jalur_logo_relatif_tanpa_url_absolut(): void
    {
        $this->artisan('migrate');
        $settings = app(DocumentSettingsResolver::class)->current('sertifikat', now());

        $array = $settings->toArray();

        foreach ($array['logos'] as $items) {
            foreach ($items as $item) {
                $this->assertArrayNotHasKey('url', $item);
                $this->assertArrayHasKey('path', $item);
                $this->assertSame('bawaan', $item['source']);
            }
        }

        $restored = DocumentSettings::fromArray($array);
        $this->assertStringStartsWith(asset('images/certificates/logo_surabaya.png'), $restored->logos['sertifikat'][0]['url']);
    }

    public function test_logo_unggahan_dihitung_dari_jalur_saat_tampil(): void
    {
        $restored = DocumentSettings::fromArray([
            'mode' => 'tte_qr',
            'logos' => [
                'sertifikat' => [['source' => 'unggahan', 'path' => 'document-logos/a.png', 'alt' => 'A', 'height_px' => 40, 'separator_before' => false]],
                'transkrip' => [],
            ],
        ]);

        $this->assertSame(asset('storage/document-logos/a.png'), $restored->logos['sertifikat'][0]['url']);
    }

    public function test_salinan_lama_dengan_url_tetap_terbaca(): void
    {
        $restored = DocumentSettings::fromArray([
            'mode' => 'tte_qr',
            'logos' => [
                'sertifikat' => [['url' => 'http://lama.test/logo.png', 'alt' => 'Lama', 'height_px' => 40, 'separator_before' => false]],
                'transkrip' => [],
            ],
        ]);

        $this->assertSame('http://lama.test/logo.png', $restored->logos['sertifikat'][0]['url']);
    }

    public function test_from_array_tahan_data_tidak_lengkap(): void
    {
        $settings = DocumentSettings::fromArray([]);

        $this->assertSame('tte_qr', $settings->mode);
        $this->assertSame('A4', $settings->paper);
    }

    public function test_data_salinan_bukan_array_jatuh_ke_legacy(): void
    {
        $this->artisan('migrate');
        $placement = $this->makeCompletedPlacement('mentor_only');
        DocumentSnapshot::query()->delete();
        DB::table('document_snapshots')->insert([
            'documentable_type' => Placement::class,
            'documentable_id' => $placement->id,
            'kind' => 'sertifikat',
            'data' => json_encode('rusak'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $settings = app(DocumentSettingsResolver::class)->forCertificate($placement);

        $this->assertTrue($settings->legacy);
    }

    public function test_jaring_pengaman_gagal_aman_saat_pembuatan_salinan_error(): void
    {
        $this->artisan('migrate');
        $placement = $this->makeCompletedPlacement('mentor_only');
        DocumentSnapshot::query()->delete();

        $resolver = new class extends DocumentSettingsResolver
        {
            public function capture(Model $documentable, string $kind, CarbonInterface $date): DocumentSnapshot
            {
                throw new \RuntimeException('gagal simpan');
            }
        };

        $settings = $resolver->forCertificate($placement->fresh());

        $this->assertFalse($settings->legacy);
        $this->assertSame(0, DocumentSnapshot::count());
    }

    public function test_opsi_boolean_dibaca_dengan_filter_var(): void
    {
        $this->artisan('migrate');

        $settings = app(DocumentSettingsResolver::class)->current('sertifikat', now(), [
            'dokumen.sertifikat.tampil_transkrip' => 'false',
            'dokumen.sertifikat.tampil_nilai_angka' => '0',
        ]);

        $this->assertFalse($settings->showTranscript);
        $this->assertFalse($settings->showScores);
    }

    public function test_isian_berisi_kurung_kurawal_tidak_diperluas_lagi(): void
    {
        $html = TemplateRenderer::render('Halo {nama} dari {instansi}', [
            'nama' => '{instansi}',
            'instansi' => 'Dinas Contoh',
        ])->toHtml();

        $this->assertSame('Halo {instansi} dari Dinas Contoh', $html);
    }

    public function test_bintang_ganda_di_dalam_isian_tidak_menjadi_strong(): void
    {
        $html = TemplateRenderer::render('Halo {nama}', ['nama' => '**tebal**'])->toHtml();

        $this->assertSame('Halo **tebal**', $html);
    }
}
