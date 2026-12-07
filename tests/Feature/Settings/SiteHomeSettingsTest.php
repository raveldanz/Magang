<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteHomeSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_keeps_default_copy_and_does_not_show_empty_sections(): void
    {
        $this->withoutVite()->get('/')->assertOk()
            ->assertSeeText('Wujudkan Pengalaman Kerja Nyata di')
            ->assertSeeText('Terbuka bagi mahasiswa D3/D4/S1 semua jurusan')
            ->assertSeeText(date('Y').' Dinas Perpustakaan dan Kearsipan Kota Surabaya. Hak Cipta Dilindungi.')
            ->assertDontSee('id="alur-magang"', false)
            ->assertDontSee('id="pertanyaan-umum"', false);
    }

    public function test_homepage_applies_fixed_content_and_footer_with_escaped_text(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        app(SystemSettings::class)->save([
            'identitas.beranda.judul' => 'Judul <b>baru</b>',
            'identitas.beranda.alur' => "Daftar akun\nKirim pengajuan",
            'identitas.beranda.persyaratan' => 'Siapkan surat pengantar',
            'identitas.beranda.faq' => 'Bagaimana cara daftar? | Buka halaman daftar akun.',
            'identitas.beranda.kontak' => 'Layanan tersedia pada jam kerja.',
            'identitas.kaki_halaman.tahun' => 2030,
            'identitas.kaki_halaman.hak_cipta' => 'Hak cipta portal contoh.',
            'identitas.kaki_halaman.tautan_label' => 'Bantuan portal',
            'identitas.kaki_halaman.tautan_url' => 'https://example.test/bantuan',
        ], $admin);

        $this->withoutVite()->get('/')->assertOk()
            ->assertSee('Judul &lt;b&gt;baru&lt;/b&gt;', false)
            ->assertDontSee('Judul <b>baru</b>', false)
            ->assertSeeInOrder(['Daftar akun', 'Kirim pengajuan', 'Siapkan surat pengantar', 'Bagaimana cara daftar?', 'Buka halaman daftar akun.'])
            ->assertSeeText('Layanan tersedia pada jam kerja.')
            ->assertSeeText('2030 Hak cipta portal contoh.')
            ->assertSee('href="https://example.test/bantuan"', false)
            ->assertSeeText('Bantuan portal');
    }

    public function test_content_validation_rejects_incomplete_faq_and_unsafe_footer_link(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->post(route('admin.system_settings.store'), [
            'kategori' => 'identitas', 'bagian' => 'beranda', 'berlaku' => 'sekarang',
            'settings' => ['identitas.beranda.faq' => "Pertanyaan | Jawaban\nTanpa jawaban"],
        ])->assertSessionHasErrors('settings.identitas.beranda.faq');

        $this->actingAs($admin)->post(route('admin.system_settings.store'), [
            'kategori' => 'identitas', 'bagian' => 'kaki-halaman', 'berlaku' => 'sekarang',
            'settings' => ['identitas.kaki_halaman.tautan_url' => 'javascript:alert(1)'],
        ])->assertSessionHasErrors('settings.identitas.kaki_halaman.tautan_url');
    }
}
