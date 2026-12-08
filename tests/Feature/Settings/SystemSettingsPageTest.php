<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Settings\SettingsPage;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SystemSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    public function test_super_admin_membuka_ringkasan(): void
    {
        $this->actingAs($this->superAdmin())
            ->get(route('admin.system_settings.index'))
            ->assertOk()
            ->assertSee('Pengaturan Sistem')
            ->assertSee('Perlu dicek')
            ->assertSee('Terjadwal')
            ->assertSee('Persiapan tahun baru');
    }

    public function test_admin_dinas_supervisor_mahasiswa_ditolak(): void
    {
        $agency = AgencyProfile::create([
            'government_name' => 'Pemerintah Kota Uji',
            'agency_name' => 'Dinas Uji',
            'city' => 'Kota Uji',
            'signee_name' => 'Pejabat Uji',
            'signee_position' => 'Kepala Dinas',
        ]);

        $users = [
            User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id]),
            User::factory()->create(['role' => 'supervisor']),
            User::factory()->create(['role' => 'mahasiswa']),
        ];

        foreach ($users as $user) {
            $this->actingAs($user)->get(route('admin.system_settings.index'))->assertForbidden();
            $this->actingAs($user)->get('/admin/pengaturan-sistem/dokumen/pengesahan')->assertForbidden();
            $this->actingAs($user)->post(route('admin.system_settings.store'), [])->assertForbidden();
        }
    }

    public function test_halaman_kategori_menampilkan_butir_dan_chip_bawaan(): void
    {
        $this->actingAs($this->superAdmin())
            ->get('/admin/pengaturan-sistem/dokumen/pengesahan')
            ->assertOk()
            ->assertSee('TTE ber-QR')
            ->assertSee('Bawaan')
            ->assertSee('Kembalikan ke bawaan');
    }

    public function test_semua_kategori_sudah_berisi_butir_dan_kategori_asing_404(): void
    {
        // Galeri Proyek adalah kategori terakhir yang dulu masih kosong (tahap 3).
        $this->actingAs($this->superAdmin())
            ->get('/admin/pengaturan-sistem/galeri-proyek')
            ->assertOk()
            ->assertDontSee('Pengaturan untuk kategori ini menyusul di tahap berikutnya.');

        $this->actingAs($this->superAdmin())
            ->get('/admin/pengaturan-sistem/tidak-ada')
            ->assertNotFound();
    }

    public function test_tinjau_tidak_menyimpan_dan_menampilkan_lama_baru(): void
    {
        $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.review'), [
                'kategori' => 'dokumen',
                'settings' => ['dokumen.kertas' => 'F4'],
                'expected' => ['dokumen.kertas' => 'A4'],
            ])
            ->assertOk()
            ->assertSee('Ukuran kertas dokumen')
            ->assertSee('A4')
            ->assertSee('F4')
            ->assertSee('Berlaku sekarang')
            ->assertSee('Berlaku mulai');

        $this->assertSame('A4', app(SystemSettings::class)->get('dokumen.kertas'));
        $this->assertSame(0, SystemSettingRevision::count());
    }

    public function test_templat_dengan_baris_baru_crlf_tidak_dianggap_berubah(): void
    {
        $narasi = app(SystemSettings::class)->get('dokumen.redaksi.sertifikat_narasi');

        $rows = app(SettingsPage::class)->diff([
            'dokumen.redaksi.sertifikat_narasi' => str_replace("\n", "\r\n", $narasi),
            'dokumen.kertas' => 'F4',
        ], []);

        $this->assertSame(['dokumen.kertas'], array_column($rows, 'key'));
    }

    public function test_tinjau_tanpa_perubahan_kembali_ke_kategori(): void
    {
        $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.review'), [
                'kategori' => 'dokumen',
                'settings' => ['dokumen.kertas' => 'A4'],
                'expected' => ['dokumen.kertas' => 'A4'],
            ])
            ->assertRedirect();
    }

    public function test_simpan_mengubah_nilai_lalu_kembali_ke_kategori_dengan_pesan(): void
    {
        $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.store'), [
                'kategori' => 'dokumen',
                'settings' => ['dokumen.kertas' => 'F4'],
                'expected' => ['dokumen.kertas' => 'A4'],
                'berlaku' => 'sekarang',
            ])
            ->assertRedirect(route('admin.system_settings.show', ['category' => 'dokumen']))
            ->assertSessionHas('success');

        $this->assertSame('F4', app(SystemSettings::class)->get('dokumen.kertas'));
    }

    public function test_simpan_terjadwal_tidak_langsung_berlaku(): void
    {
        $this->actingAs($this->superAdmin())
            ->post(route('admin.system_settings.store'), [
                'kategori' => 'dokumen',
                'settings' => ['dokumen.kertas' => 'F4'],
                'expected' => ['dokumen.kertas' => 'A4'],
                'berlaku' => 'tanggal',
                'tanggal' => now('Asia/Jakarta')->addDays(5)->format('Y-m-d'),
            ])
            ->assertSessionHas('success');

        $this->assertSame('A4', app(SystemSettings::class)->get('dokumen.kertas'));
        $this->assertSame(1, SystemSettingRevision::pending()->count());
    }

    public function test_simpan_bentrok_menampilkan_galat_sudah_diubah_orang_lain(): void
    {
        $admin = $this->superAdmin();
        app(SystemSettings::class)->save(['dokumen.kertas' => 'F4'], $admin);

        $this->actingAs($admin)
            ->post(route('admin.system_settings.store'), [
                'kategori' => 'dokumen',
                'settings' => ['dokumen.kertas' => 'A4'],
                'expected' => ['dokumen.kertas' => 'A4'],
                'berlaku' => 'sekarang',
            ])
            ->assertRedirect(route('admin.system_settings.show', ['category' => 'dokumen']))
            ->assertSessionHasErrors(['settings.dokumen.kertas']);

        $this->followingRedirects()
            ->actingAs($admin)
            ->post(route('admin.system_settings.store'), [
                'kategori' => 'dokumen',
                'settings' => ['dokumen.kertas' => 'A4'],
                'expected' => ['dokumen.kertas' => 'A4'],
                'berlaku' => 'sekarang',
            ])
            ->assertSee('sudah diubah orang lain');

        $this->assertSame('F4', app(SystemSettings::class)->get('dokumen.kertas'));
    }

    public function test_riwayat_menampilkan_revisi_dan_kembalikan_berfungsi(): void
    {
        $admin = $this->superAdmin();
        $revision = app(SystemSettings::class)->save(['dokumen.kertas' => 'F4'], $admin)->first();

        $this->actingAs($admin)
            ->get(route('admin.system_settings.history'))
            ->assertOk()
            ->assertSee('Ukuran kertas dokumen')
            ->assertSee('Kembalikan');

        $this->actingAs($admin)
            ->post(route('admin.system_settings.revert', $revision))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('A4', app(SystemSettings::class)->get('dokumen.kertas'));
    }

    public function test_batalkan_revisi_terjadwal(): void
    {
        $admin = $this->superAdmin();
        $revision = app(SystemSettings::class)->save(
            ['dokumen.kertas' => 'F4'],
            $admin,
            now('Asia/Jakarta')->addDays(3)
        )->first();

        $this->actingAs($admin)
            ->post(route('admin.system_settings.cancel', $revision))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($revision->fresh()->cancelled_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'SYSTEM_SETTING_CANCEL']);
    }

    public function test_menu_navigasi_hanya_untuk_super_admin(): void
    {
        $this->actingAs($this->superAdmin())
            ->get(route('admin.system_settings.index'))
            ->assertSee(route('admin.system_settings.index'), false);

        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($mahasiswa)
            ->get(route('dashboard'))
            ->assertDontSee('Pengaturan Sistem');
    }

    public function test_tanpa_tabel_menampilkan_pesan_pembaruan_basis_data(): void
    {
        $admin = $this->superAdmin();
        Schema::drop('system_setting_revisions');
        Schema::drop('system_settings');

        foreach (['/admin/pengaturan-sistem', '/admin/pengaturan-sistem/dokumen/pengesahan', '/admin/pengaturan-sistem/riwayat'] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertSee('Jalankan pembaruan basis data (php artisan migrate) sebelum memakai Pengaturan Sistem.')
                ->assertDontSee('Tinjau dan simpan');
        }
    }

    public function test_tanpa_tabel_simpan_dan_tinjau_menampilkan_pesan_pembaruan_basis_data(): void
    {
        $admin = $this->superAdmin();
        Schema::drop('system_setting_revisions');
        Schema::drop('system_settings');

        $this->actingAs($admin)
            ->post(route('admin.system_settings.store'), ['settings' => ['dokumen.kertas' => 'F4'], 'berlaku' => 'sekarang'])
            ->assertOk()
            ->assertSee('Jalankan pembaruan basis data (php artisan migrate) sebelum memakai Pengaturan Sistem.');

        $this->actingAs($admin)
            ->post(route('admin.system_settings.review'), ['settings' => ['dokumen.kertas' => 'F4']])
            ->assertOk()
            ->assertSee('Jalankan pembaruan basis data (php artisan migrate) sebelum memakai Pengaturan Sistem.');
    }
}
