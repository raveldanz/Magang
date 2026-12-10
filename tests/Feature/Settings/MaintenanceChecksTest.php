<?php

namespace Tests\Feature\Settings;

use App\Models\Signatory;
use App\Models\User;
use App\Services\Maintenance\MaintenanceChecks;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MaintenanceChecksTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storagePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'sip-perawatan-'.uniqid();
        File::ensureDirectoryExists($this->storagePath.DIRECTORY_SEPARATOR.'app');
        $this->app->useStoragePath($this->storagePath);

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storagePath);

        parent::tearDown();
    }

    private function signatory(?string $endsOn, string $startsOn = '2020-01-01'): Signatory
    {
        return Signatory::forceCreate([
            'name' => 'Pejabat Uji',
            'position' => 'Kepala Dinas',
            'documents' => ['sertifikat', 'surat'],
            'starts_on' => $startsOn,
            'ends_on' => $endsOn,
        ]);
    }

    private function allTitles(): string
    {
        return implode(' | ', array_column(app(MaintenanceChecks::class)->items(), 'title'));
    }

    public function test_tanpa_pejabat_berlaku_muncul_peringatan_segera(): void
    {
        $items = app(MaintenanceChecks::class)->items();

        $this->assertSame('bahaya', $items[0]['level']);
        $this->assertStringContainsString('Belum ada pejabat penandatangan', $items[0]['title']);
    }

    public function test_pejabat_yang_hampir_habis_masa_berlakunya_diingatkan(): void
    {
        $this->signatory(now()->addDays(30)->toDateString());

        $this->assertStringContainsString('Masa berlaku pejabat penandatangan sertifikat berakhir', $this->allTitles());
    }

    public function test_tidak_diingatkan_bila_sudah_ada_pejabat_pengganti(): void
    {
        $this->signatory(now()->addDays(30)->toDateString());
        $this->signatory(null, now()->addDays(31)->toDateString());

        $this->assertStringNotContainsString('pejabat penandatangan', $this->allTitles());
    }

    public function test_super_admin_tunggal_dan_cadangan_mati_diingatkan(): void
    {
        $titles = $this->allTitles();
        $this->assertStringContainsString('Hanya ada satu Super Admin aktif', $titles);
        $this->assertStringContainsString('Cadangan database otomatis belum aktif', $titles);

        User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
        app(SystemSettings::class)->save(['keamanan.cadangan.aktif' => true], $this->superAdmin);

        $titles = $this->allTitles();
        $this->assertStringNotContainsString('Hanya ada satu Super Admin aktif', $titles);
        $this->assertStringContainsString('Cadangan otomatis aktif tetapi belum pernah dibuat', $titles);
    }

    public function test_email_mode_log_dicatat_sebagai_info(): void
    {
        config(['mail.default' => 'log']);
        $this->assertStringContainsString('Pengiriman email belum diaktifkan', $this->allTitles());

        config(['mail.default' => 'smtp']);
        $this->assertStringNotContainsString('Pengiriman email belum diaktifkan', $this->allTitles());
    }

    public function test_panel_perawatan_tampil_di_dasbor_super_admin(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Perawatan sistem')
            ->assertSee('Belum ada pejabat penandatangan');
    }

    public function test_lupa_password_berterus_terang_saat_email_belum_aktif(): void
    {
        config(['mail.default' => 'log']);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Pemulihan lewat email belum tersedia')
            ->assertDontSee('Kirim Tautan Atur Ulang');

        $this->post(route('password.email'), ['email' => $this->superAdmin->email])
            ->assertSessionHasErrors('email');
    }
}
