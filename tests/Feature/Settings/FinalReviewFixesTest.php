<?php

namespace Tests\Feature\Settings;

use App\Models\DocumentLogo;
use App\Models\DocumentSnapshot;
use App\Models\Signatory;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\Documents\LogoManager;
use App\Services\Documents\SignatoryManager;
use App\Services\Documents\SignatureImageStore;
use App\Services\Settings\SystemSettings;
use App\Settings\ReadinessChecker;
use App\Settings\SettingRegistry;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Perbaikan temuan tinjauan akhir Pengaturan Sistem tahap 1.
 */
class FinalReviewFixesTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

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
        return User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'unit_id' => null]);
    }

    private function setMode(string $key, string $value): void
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

    private function signatoryWithImages(array $override = []): Signatory
    {
        $store = app(SignatureImageStore::class);

        return Signatory::create(array_merge([
            'name' => 'Pejabat Rekaan, S.Sos.',
            'position' => 'Kepala Bidang Contoh',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'signature_path' => $store->store(UploadedFile::fake()->image('ttd.png', 60, 30), 'tanda-tangan'),
            'stamp_path' => $store->store(UploadedFile::fake()->image('stempel.png', 40, 40), 'stempel'),
        ], $override));
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Pelaksana Tugas Contoh',
            'position' => 'Plt. Kepala Dinas Contoh',
            'is_acting' => '1',
            'documents' => ['sertifikat', 'surat'],
            'starts_on' => '2026-11-30',
            'ends_on' => '',
        ], $override);
    }

    public function test_menghapus_satu_satunya_pejabat_pada_mode_basah_ditolak(): void
    {
        $this->setMode('dokumen.pengesahan.surat', 'basah');
        $signatory = $this->signatoryWithImages();

        try {
            app(SignatoryManager::class)->delete($signatory, $this->superAdmin());
            $this->fail('Penghapusan seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('Mode pengesahan surat memakai tanda tangan basah', collect($e->errors())->flatten()->first());
        }

        $this->assertNotNull($signatory->fresh());
    }

    public function test_menambah_plt_tanpa_gambar_pada_mode_basah_ditolak(): void
    {
        $this->setMode('dokumen.pengesahan.sertifikat', 'gabungan');
        $this->signatoryWithImages();

        $this->expectException(ValidationException::class);

        try {
            app(SignatoryManager::class)->create($this->payload(), $this->superAdmin());
        } finally {
            $this->assertSame(1, Signatory::count());
        }
    }

    public function test_mode_tte_qr_tetap_boleh_menghapus_dan_menambah_tanpa_gambar(): void
    {
        $signatory = $this->signatoryWithImages();
        $manager = app(SignatoryManager::class);

        $manager->create($this->payload(), $this->superAdmin());
        $manager->delete($signatory, $this->superAdmin());

        $this->assertSame(1, Signatory::count());
    }

    public function test_mode_basah_dengan_pejabat_penerus_berisi_gambar_diterima(): void
    {
        $this->setMode('dokumen.pengesahan.surat', 'basah');
        $old = $this->signatoryWithImages();
        $store = app(SignatureImageStore::class);

        app(SignatoryManager::class)->create(
            $this->payload(['is_acting' => '0']),
            $this->superAdmin(),
            UploadedFile::fake()->image('ttd.png', 60, 30),
            UploadedFile::fake()->image('stempel.png', 40, 40),
        );
        app(SignatoryManager::class)->delete($old, $this->superAdmin());

        $this->assertSame(1, Signatory::count());
        $this->assertNotNull($store);
    }

    public function test_peringatan_kesiapan_bila_mode_basah_tanpa_pejabat_aktif(): void
    {
        $this->setMode('dokumen.pengesahan.surat', 'basah');

        $messages = collect(app(ReadinessChecker::class)->warnings())->pluck('message')->implode('|');

        $this->assertStringContainsString('Belum ada pejabat aktif', $messages);
    }

    public function test_pemuatan_pengaturan_yang_gagal_tidak_disimpan_di_cache(): void
    {
        Cache::forget('system_settings:v1');
        SystemSetting::create(['key' => 'dokumen.kertas', 'value' => 'F4']);
        SystemSetting::retrieved(function () {
            throw new \RuntimeException('DB bermasalah');
        });

        $this->assertSame('A4', app(SystemSettings::class)->get('dokumen.kertas'));
        $this->assertFalse(Cache::has('system_settings:v1'));

        SystemSetting::flushEventListeners();
        app()->forgetScopedInstances();

        $this->assertSame('F4', app(SystemSettings::class)->get('dokumen.kertas'));
    }

    public function test_tabel_pengaturan_hilang_lalu_ada_kembali_tidak_tersangkut_cache(): void
    {
        Cache::forget('system_settings:v1');
        Schema::drop('system_settings');

        $this->assertSame('A4', app(SystemSettings::class)->get('dokumen.kertas'));

        Schema::create('system_settings', function ($table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });
        SystemSetting::create(['key' => 'dokumen.kertas', 'value' => 'F4']);
        app()->forgetScopedInstances();

        $this->assertSame('F4', app(SystemSettings::class)->get('dokumen.kertas'));
    }

    public function test_halaman_sertifikat_dan_surat_terbuka_tanpa_tabel_salinan(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        Schema::drop('document_snapshots');

        $admin = $this->superAdmin();
        $this->actingAs($admin)->get(route('admin.certificates.show', $placement->id))->assertOk();
        $this->actingAs($admin)->get(route('admin.applications.letter', $placement->application_id))->assertOk();
    }

    public function test_pratinjau_sertifikat_belum_disahkan_memakai_pejabat_pada_tanggal_terbit(): void
    {
        $this->signatoryWithImages([
            'name' => 'Pejabat Lama Rekaan',
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-11-25',
        ]);
        $placement = $this->makeCompletedPlacement('mentor_only');
        DB::table('certificates')->where('placement_id', $placement->id)->update([
            'approval_status' => 'waiting_approval',
            'issued_at' => '2026-11-20',
        ]);
        DocumentSnapshot::query()->delete();

        $this->actingAs($this->superAdmin())
            ->get(route('admin.certificates.show', $placement->id))
            ->assertOk()
            ->assertSee('Pejabat Lama Rekaan');
    }

    public function test_mengganti_gambar_logo_bawaan_ditolak(): void
    {
        $logo = DocumentLogo::create([
            'document' => 'sertifikat',
            'source' => 'bawaan',
            'path' => 'images/logo-bawaan.png',
            'alt' => 'Logo bawaan',
            'height_px' => 40,
            'sort' => 1,
            'visible' => true,
        ]);

        $this->expectException(ValidationException::class);

        app(LogoManager::class)->update(
            $logo,
            ['alt' => 'Logo bawaan', 'height_px' => 40, 'visible' => true],
            $this->superAdmin(),
            UploadedFile::fake()->image('baru.png', 100, 100),
        );
    }

    public function test_rincian_cek_keaslian_menyebut_hanya_dokumen_baru(): void
    {
        $help = app(SettingRegistry::class)->get('dokumen.cek_keaslian.rincian')->help;

        $this->assertStringContainsString('terbit setelah perubahan', $help);
    }
}
