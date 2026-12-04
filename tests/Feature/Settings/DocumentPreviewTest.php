<?php

namespace Tests\Feature\Settings;

use App\Models\CertificateTheme;
use App\Models\DocumentSnapshot;
use App\Models\SystemSetting;
use App\Models\User;
use App\Support\Setting;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Pratinjau dokumen di halaman pengaturan: memakai isian yang belum disimpan, tanpa menyimpan apa pun.
 */
class DocumentPreviewTest extends TestCase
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

    public function test_pratinjau_menampilkan_nilai_belum_disimpan_tanpa_menyimpan(): void
    {
        $this->makeCompletedPlacement('mentor_only');
        DocumentSnapshot::query()->delete();
        $snapshots = DocumentSnapshot::count();
        $settings = SystemSetting::count();

        $response = $this->actingAs($this->superAdmin())->post(
            route('admin.system_settings.preview', ['document' => 'sertifikat']),
            ['settings' => ['dokumen.redaksi.sertifikat_judul' => 'PIAGAM', 'dokumen.kertas' => 'F4']]
        );

        $response->assertOk()->assertSee('PIAGAM')->assertSee('330mm');
        $this->assertSame('SERTIFIKAT', Setting::get('dokumen.redaksi.sertifikat_judul'));
        $this->assertSame($snapshots, DocumentSnapshot::count());
        $this->assertSame($settings, SystemSetting::count());
    }

    public function test_pratinjau_surat_memakai_contoh_tanpa_menyimpan(): void
    {
        $admin = $this->superAdmin();
        $snapshots = DocumentSnapshot::count();

        $this->actingAs($admin)
            ->post(route('admin.system_settings.preview', ['document' => 'surat']), ['settings' => ['dokumen.kertas' => 'F4']])
            ->assertOk()
            ->assertSee('215mm 330mm');

        $this->assertSame($snapshots, DocumentSnapshot::count());
    }

    public function test_pratinjau_menolak_nilai_tidak_valid(): void
    {
        $this->makeCompletedPlacement('mentor_only');

        $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.preview', ['document' => 'sertifikat']), ['settings' => ['dokumen.kertas' => 'A0']])
            ->assertStatus(422)
            ->assertViewIs('admin.system-settings.preview-message')
            ->assertSee('Pratinjau belum bisa ditampilkan');
    }

    public function test_pratinjau_sertifikat_tanpa_peserta_lulus_menampilkan_pesan(): void
    {
        $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.preview', ['document' => 'sertifikat']), ['settings' => []])
            ->assertOk()
            ->assertViewIs('admin.system-settings.preview-message')
            ->assertSee('Belum ada peserta magang yang lulus');
    }

    public function test_pratinjau_sertifikat_memakai_tema_tahun_penempatan(): void
    {
        $placement = $this->makeCompletedPlacement('mentor_only');
        $year = (int) Carbon::parse($placement->application->end_date)->year;
        $base = [
            'primary_color' => '#00A3C4', 'secondary_color' => '#F36F21', 'accent_color' => '#D97706',
            'number_format_pattern' => '400.14.5.4/{NUMBER}/436.7.17/{YEAR}', 'city' => 'Surabaya',
        ];
        CertificateTheme::where('year', $year)->exists()
            || CertificateTheme::create($base + ['year' => $year, 'theme_name' => 'Tema Penempatan', 'is_active' => false]);
        CertificateTheme::query()->update(['is_active' => false]);
        CertificateTheme::create($base + ['year' => $year + 3, 'theme_name' => 'Tema Aktif Lain', 'is_active' => true]);

        $response = $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.preview', ['document' => 'sertifikat']), ['settings' => []]);

        $response->assertOk();
        $this->assertSame($year, $response->viewData('theme')->year);
    }

    public function test_pratinjau_hanya_super_admin(): void
    {
        $unit = $this->makeAgencyUnit();
        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $unit->agency_profile_id, 'unit_id' => $unit->id]);

        $this->actingAs($admin)
            ->post(route('admin.system_settings.preview', ['document' => 'sertifikat']), ['settings' => []])
            ->assertForbidden();
    }
}
