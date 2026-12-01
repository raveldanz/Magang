<?php

namespace Tests\Feature\Settings;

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
            ->assertSessionHasErrors('settings.dokumen.kertas');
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
