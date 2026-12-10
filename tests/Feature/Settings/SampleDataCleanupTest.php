<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Accounts\SampleDataCleaner;
use App\Services\Security\DatabaseBackups;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SampleDataCleanupTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $adminDinas;

    private User $mentor;

    private Unit $unit;

    private University $univ;

    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storagePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'sip-data-contoh-'.uniqid();
        File::ensureDirectoryExists($this->storagePath.DIRECTORY_SEPARATOR.'app');
        $this->app->useStoragePath($this->storagePath);

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji', 'quota' => 10]);
        $this->unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji', 'quota' => 10]);
        $this->adminDinas = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id, 'status' => 'active', 'name' => 'Admin Dinas Asli']);
        $this->mentor = User::factory()->create(['role' => 'mentor', 'agency_profile_id' => $agency->id, 'status' => 'active', 'name' => 'Mentor Asli']);
        $this->univ = University::create(['name' => 'Universitas Contoh', 'code' => 'UC']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storagePath);

        parent::tearDown();
    }

    private function studentWithPlacement(string $name): array
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active', 'name' => $name, 'university_id' => $this->univ->id]);
        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $this->unit->id,
            'status' => 'active',
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
        ]);
        $placement = Placement::create(['application_id' => $application->id, 'mentor_id' => $this->mentor->id]);

        return [$student, $application, $placement];
    }

    public function test_daftar_hanya_berisi_akun_contoh_tanpa_akun_dinas_dan_dilindungi(): void
    {
        $this->studentWithPlacement('Peserta Contoh');
        $protected = User::factory()->create(['role' => 'mahasiswa', 'name' => 'Peserta Asli Dilindungi']);
        $protected->forceFill(['is_protected' => true])->save();

        $this->actingAs($this->superAdmin)
            ->get(route('admin.system_settings.sample_data.index'))
            ->assertOk()
            ->assertSee('Peserta Contoh')
            ->assertDontSee('Peserta Asli Dilindungi')
            ->assertDontSee('Admin Dinas Asli')
            ->assertDontSee('Mentor Asli');
    }

    public function test_pratinjau_menampilkan_dampak_tanpa_menghapus(): void
    {
        [$student, $application] = $this->studentWithPlacement('Peserta Contoh');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.system_settings.sample_data.preview'), ['ids' => [$student->id]])
            ->assertOk()
            ->assertSee('Periksa sebelum menghapus')
            ->assertSee(SampleDataCleaner::CONFIRM_PHRASE);

        $this->assertNotNull($student->fresh());
        $this->assertNotNull($application->fresh());
    }

    public function test_kalimat_konfirmasi_salah_tidak_menghapus_apa_pun(): void
    {
        [$student] = $this->studentWithPlacement('Peserta Contoh');

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.system_settings.sample_data.destroy'), ['ids' => [$student->id], 'konfirmasi' => 'hapus'])
            ->assertOk()
            ->assertSee('Kalimat konfirmasi tidak sesuai');

        $this->assertNotNull($student->fresh());
        $this->assertSame([], app(DatabaseBackups::class)->all());
    }

    public function test_hapus_membuat_cadangan_lalu_menghapus_akun_contoh_beserta_datanya(): void
    {
        [$student, $application, $placement] = $this->studentWithPlacement('Peserta Contoh');
        $dosen = User::factory()->create(['role' => 'dosen', 'status' => 'active', 'university_id' => $this->univ->id]);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.system_settings.sample_data.destroy'), [
                // Id akun dinas diselipkan: harus diabaikan.
                'ids' => [$student->id, $dosen->id, $this->adminDinas->id, $this->mentor->id, $this->superAdmin->id],
                'konfirmasi' => SampleDataCleaner::CONFIRM_PHRASE,
            ])
            ->assertRedirect(route('admin.system_settings.sample_data.index'))
            ->assertSessionHas('success');

        $this->assertNull($student->fresh());
        $this->assertNull($dosen->fresh());
        $this->assertNull($application->fresh());
        $this->assertNull($placement->fresh());

        $this->assertNotNull($this->adminDinas->fresh());
        $this->assertNotNull($this->mentor->fresh());
        $this->assertNotNull($this->superAdmin->fresh());

        $this->assertCount(1, app(DatabaseBackups::class)->all());
        $this->assertTrue(AuditLog::where('action', 'SAMPLE_DATA_PURGE')->exists());
    }

    public function test_pilih_semua_hasil_saringan_hanya_menghapus_peran_yang_disaring(): void
    {
        [$student] = $this->studentWithPlacement('Peserta Contoh');
        $dosen = User::factory()->create(['role' => 'dosen', 'status' => 'active']);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.system_settings.sample_data.destroy'), [
                'semua' => 1,
                'peran' => 'mahasiswa',
                'konfirmasi' => SampleDataCleaner::CONFIRM_PHRASE,
            ])
            ->assertSessionHas('success');

        $this->assertNull($student->fresh());
        $this->assertNotNull($dosen->fresh());
    }

    public function test_hanya_super_admin_yang_bisa_membuka_menu_ini(): void
    {
        $this->actingAs($this->adminDinas)
            ->get(route('admin.system_settings.sample_data.index'))
            ->assertForbidden();
    }

    public function test_kartu_akun_dan_peran_tampil_di_keamanan(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'akun']))
            ->assertOk()
            ->assertSee('Akun dan peran')
            ->assertSee('Bersihkan data contoh')
            ->assertSee('Akun Dilindungi');
    }
}
