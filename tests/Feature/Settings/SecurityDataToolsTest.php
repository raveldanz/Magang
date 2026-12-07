<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Unit;
use App\Models\User;
use App\Services\Security\DatabaseBackups;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityDataToolsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private Unit $unit;

    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        $this->storagePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'sip-cadangan-'.uniqid();
        File::ensureDirectoryExists($this->storagePath.DIRECTORY_SEPARATOR.'app');
        $this->app->useStoragePath($this->storagePath);

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Contoh', 'quota' => 10]);
        $this->unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Contoh', 'quota' => 5]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storagePath);

        parent::tearDown();
    }

    private function save(array $changes): void
    {
        app(SystemSettings::class)->save($changes, $this->superAdmin);
    }

    private function participant(string $status, ?string $endDate, string $prefix): array
    {
        $user = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $profileFiles = [
            'cv_path' => "documents/profil/{$prefix}-cv.pdf",
            'id_card_path' => "documents/profil/{$prefix}-ktp.jpg",
        ];
        $user->studentProfile()->create(['nim' => uniqid(), 'universitas' => 'Universitas Contoh', 'jurusan' => 'Informatika', 'phone' => '0800'] + $profileFiles);

        $applicationFiles = [
            'proposal_letter_path' => "documents/pengajuan/{$prefix}-surat.pdf",
            'transcript_path' => "documents/pengajuan/{$prefix}-transkrip.pdf",
        ];
        $application = Application::create([
            'user_id' => $user->id, 'unit_id' => $this->unit->id, 'status' => $status,
            'start_date' => $endDate ? now()->parse($endDate)->subMonths(2)->toDateString() : null,
            'end_date' => $endDate,
        ] + $applicationFiles);

        foreach ($profileFiles + $applicationFiles as $path) {
            Storage::disk('local')->put($path, 'isi');
        }

        return [$user, $application, array_values($profileFiles + $applicationFiles)];
    }

    public function test_berkas_pribadi_lama_ditampilkan_dulu_dan_baru_dihapus_setelah_dikonfirmasi(): void
    {
        [$oldUser, $oldApplication, $oldFiles] = $this->participant('completed', now()->subYears(6)->toDateString(), 'lama');
        [, $recentApplication, $recentFiles] = $this->participant('completed', now()->subYears(2)->toDateString(), 'baru');
        [, , $activeFiles] = $this->participant('active', now()->subYears(7)->toDateString(), 'aktif');

        $page = route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'data-pribadi']);
        $this->actingAs($this->superAdmin)->get($page)
            ->assertOk()
            ->assertSee('1 pengajuan, 1 profil peserta')
            ->assertSee($oldUser->name)
            ->assertSee('Pembersihan belum diizinkan.')
            ->assertDontSee(route('admin.system_settings.security.purge_personal_files'));

        $this->post(route('admin.system_settings.security.purge_personal_files'), ['konfirmasi' => '1'])
            ->assertSessionHas('error');
        Storage::disk('local')->assertExists($oldFiles);

        $this->save(['keamanan.data_pribadi.aktif' => true]);
        $this->actingAs($this->superAdmin)->get($page)->assertSee(route('admin.system_settings.security.purge_personal_files'));

        $this->post(route('admin.system_settings.security.purge_personal_files'))->assertSessionHasErrors('konfirmasi');
        Storage::disk('local')->assertExists($oldFiles);

        $this->post(route('admin.system_settings.security.purge_personal_files'), ['konfirmasi' => '1'])
            ->assertSessionHas('success', 'Berkas pribadi dibersihkan: 1 pengajuan, 1 profil, 0 berkas kelompok (4 berkas dihapus).');

        Storage::disk('local')->assertMissing($oldFiles);
        Storage::disk('local')->assertExists($recentFiles);
        Storage::disk('local')->assertExists($activeFiles);

        $oldApplication->refresh();
        $this->assertNull($oldApplication->proposal_letter_path);
        $this->assertNull($oldApplication->transcript_path);
        $this->assertNull($oldUser->studentProfile->fresh()->cv_path);
        $this->assertSame('completed', $oldApplication->status->value);
        $this->assertNotNull($recentApplication->fresh()->proposal_letter_path);

        $log = AuditLog::where('action', 'PERSONAL_FILES_PURGE')->firstOrFail();
        $details = is_array($log->details) ? $log->details : json_decode((string) $log->details, true);
        $this->assertSame(4, $details['files']);
    }

    public function test_profil_tetap_disimpan_bila_peserta_masih_punya_pengajuan_berjalan(): void
    {
        [$user, , $files] = $this->participant('completed', now()->subYears(8)->toDateString(), 'ulang');
        Application::create(['user_id' => $user->id, 'unit_id' => $this->unit->id, 'status' => 'pending', 'start_date' => now()->addMonth()->toDateString(), 'end_date' => now()->addMonths(3)->toDateString()]);
        $this->save(['keamanan.data_pribadi.aktif' => true]);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.system_settings.security.purge_personal_files'), ['konfirmasi' => '1'])
            ->assertSessionHas('success', 'Berkas pribadi dibersihkan: 1 pengajuan, 0 profil, 0 berkas kelompok (2 berkas dihapus).');

        $this->assertNotNull($user->studentProfile->fresh()->cv_path);
        Storage::disk('local')->assertExists($files[0]);
    }

    public function test_berkas_yang_dipakai_bersama_profil_aktif_tidak_ikut_terhapus(): void
    {
        [$user, $oldApplication] = $this->participant('completed', now()->subYears(8)->toDateString(), 'bersama');
        $sharedCv = $user->studentProfile->cv_path;
        $oldApplication->forceFill(['cv_path' => $sharedCv])->save();
        Application::create(['user_id' => $user->id, 'unit_id' => $this->unit->id, 'status' => 'pending', 'start_date' => now()->addMonth()->toDateString(), 'end_date' => now()->addMonths(3)->toDateString(), 'cv_path' => $sharedCv]);
        $this->save(['keamanan.data_pribadi.aktif' => true]);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.system_settings.security.purge_personal_files'), ['konfirmasi' => '1'])
            ->assertSessionHas('success', 'Berkas pribadi dibersihkan: 1 pengajuan, 0 profil, 0 berkas kelompok (2 berkas dihapus).');

        $this->assertNull($oldApplication->fresh()->cv_path);
        $this->assertSame($sharedCv, $user->studentProfile->fresh()->cv_path);
        Storage::disk('local')->assertExists($sharedCv);
    }

    public function test_cadangan_manual_bisa_dibuat_dan_diunduh_hanya_oleh_super_admin(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.system_settings.security.backup_create'))
            ->assertSessionHas('success');

        $backups = app(DatabaseBackups::class)->all();
        $this->assertCount(1, $backups);
        $name = $backups[0]['name'];
        $this->assertStringStartsWith(DatabaseBackups::MANUAL_PREFIX, $name);

        $this->get(route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'cadangan']))
            ->assertOk()
            ->assertSee($name);

        $this->get(route('admin.system_settings.security.backup_download', $name))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->assertTrue(AuditLog::where('action', 'DATABASE_BACKUP_DOWNLOAD')->exists());

        $this->get(route('admin.system_settings.security.backup_download', 'tidak_ada.sql'))->assertNotFound();

        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $this->unit->agency_profile_id, 'status' => 'active']);
        $this->actingAs($admin)->get(route('admin.system_settings.security.backup_download', $name))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.system_settings.security.backup_create'))->assertForbidden();
    }

    public function test_cadangan_terjadwal_mengikuti_pengaturan_dan_menyimpan_jumlah_terbatas(): void
    {
        $backups = app(DatabaseBackups::class);

        $this->artisan('app:backup-database')->assertSuccessful();
        $this->assertSame([], $backups->all());

        $this->save(['keamanan.cadangan.aktif' => true, 'keamanan.cadangan.simpan' => 2]);
        $this->artisan('app:backup-database')->assertSuccessful();
        $this->assertCount(1, $backups->all());
        $this->assertFalse($backups->due());

        foreach (['20200101_000000', '20200102_000000'] as $i => $stamp) {
            $path = $backups->directory().DIRECTORY_SEPARATOR.DatabaseBackups::AUTO_PREFIX.$stamp.'.sql';
            File::put($path, '-- lama');
            touch($path, now()->subDays(10 - $i)->getTimestamp());
        }
        File::put($backups->directory().DIRECTORY_SEPARATOR.DatabaseBackups::MANUAL_PREFIX.'20200101_000000.sql', '-- manual');

        $this->assertSame(1, $backups->prune());
        $names = array_column($backups->all(), 'name');
        $this->assertNotContains(DatabaseBackups::AUTO_PREFIX.'20200101_000000.sql', $names);
        $this->assertContains(DatabaseBackups::AUTO_PREFIX.'20200102_000000.sql', $names);
        $this->assertContains(DatabaseBackups::MANUAL_PREFIX.'20200101_000000.sql', $names);
    }
}
