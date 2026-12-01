<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\Settings\SettingsTransfer;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SettingsTransferTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    public function test_ekspor_hanya_berisi_butir_yang_diubah_dan_tanpa_jalur_gambar(): void
    {
        $user = $this->admin();
        $service = app(SystemSettings::class);
        $service->save(['dokumen.kertas' => 'F4'], $user);

        $export = app(SettingsTransfer::class)->export();

        $this->assertSame('sip-magang-pengaturan', $export['format']);
        $this->assertSame(1, $export['versi']);
        $this->assertArrayHasKey('dibuat', $export);
        $this->assertSame(['dokumen.kertas' => 'F4'], $export['pengaturan']);
        $this->assertSame([], $export['pejabat']);
        $this->assertArrayNotHasKey('logo', $export);

        $response = $this->actingAs($user)->get(route('admin.system_settings.export'));
        $response->assertOk();
        $response->assertHeader('Content-Disposition');
        $disposition = $response->headers->get('Content-Disposition');
        $this->assertMatchesRegularExpression('/pengaturan-sip-magang-\d{8}\.json/', $disposition);
    }

    public function test_impor_menampilkan_tinjau_lalu_menyimpan(): void
    {
        $user = $this->admin();

        $payload = json_encode([
            'format' => 'sip-magang-pengaturan',
            'versi' => 1,
            'dibuat' => now()->toIso8601String(),
            'pengaturan' => ['dokumen.kertas' => 'F4'],
            'pejabat' => [],
        ]);

        $file = UploadedFile::fake()->createWithContent('pengaturan.json', $payload);

        $response = $this->actingAs($user)->post(route('admin.system_settings.import'), [
            'berkas' => $file,
        ]);

        $response->assertOk();
        $response->assertViewIs('admin.system-settings.review');
        $response->assertSee('dokumen.kertas', false);

        $service = app(SystemSettings::class);
        $this->assertSame('A4', $service->get('dokumen.kertas'));

        $storeResponse = $this->actingAs($user)->post(route('admin.system_settings.store'), [
            'settings' => ['dokumen.kertas' => 'F4'],
            'expected' => ['dokumen.kertas' => 'A4'],
            'berlaku' => 'sekarang',
        ]);

        $storeResponse->assertRedirect();
        $this->assertSame('F4', $service->get('dokumen.kertas'));
    }

    public function test_impor_mengabaikan_kunci_tak_dikenal_dan_memberitahukannya(): void
    {
        $user = $this->admin();

        $payload = json_encode([
            'format' => 'sip-magang-pengaturan',
            'versi' => 1,
            'dibuat' => now()->toIso8601String(),
            'pengaturan' => [
                'dokumen.kertas' => 'F4',
                'kunci.tidak.dikenal' => 'apa saja',
            ],
            'pejabat' => [],
        ]);

        $file = UploadedFile::fake()->createWithContent('pengaturan.json', $payload);

        $parsed = app(SettingsTransfer::class)->parse($file);

        $this->assertSame(['kunci.tidak.dikenal'], $parsed['ignored']);
        $this->assertCount(1, $parsed['changes']);
        $this->assertSame('dokumen.kertas', $parsed['changes'][0]['key']);

        $response = $this->actingAs($user)->post(route('admin.system_settings.import'), [
            'berkas' => $file,
        ]);

        $response->assertOk();
        $response->assertSee('kunci.tidak.dikenal', false);
    }

    public function test_impor_menolak_nilai_tidak_valid(): void
    {
        $user = $this->admin();

        $payload = json_encode([
            'format' => 'sip-magang-pengaturan',
            'versi' => 1,
            'dibuat' => now()->toIso8601String(),
            'pengaturan' => ['dokumen.kertas' => 'A5-tidak-valid'],
            'pejabat' => [],
        ]);

        $file = UploadedFile::fake()->createWithContent('pengaturan.json', $payload);

        $response = $this->actingAs($user)->post(route('admin.system_settings.import'), [
            'berkas' => $file,
        ]);

        $response->assertSessionHasErrors('berkas');

        $service = app(SystemSettings::class);
        $this->assertSame('A4', $service->get('dokumen.kertas'));
    }

    public function test_impor_menolak_berkas_bukan_ekspor(): void
    {
        $user = $this->admin();

        $file = UploadedFile::fake()->createWithContent('lain.json', json_encode(['foo' => 'bar']));

        $this->expectException(ValidationException::class);

        app(SettingsTransfer::class)->parse($file);
    }

    public function test_impor_menolak_berkas_bukan_ekspor_lewat_http(): void
    {
        $user = $this->admin();

        $file = UploadedFile::fake()->createWithContent('lain.json', json_encode(['foo' => 'bar']));

        $response = $this->actingAs($user)->post(route('admin.system_settings.import'), [
            'berkas' => $file,
        ]);

        $response->assertSessionHasErrors('berkas');
    }

    public function test_bukan_super_admin_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get(route('admin.system_settings.export'))->assertForbidden();

        $file = UploadedFile::fake()->createWithContent('pengaturan.json', json_encode([
            'format' => 'sip-magang-pengaturan',
            'versi' => 1,
            'dibuat' => now()->toIso8601String(),
            'pengaturan' => [],
            'pejabat' => [],
        ]));

        $this->actingAs($user)->post(route('admin.system_settings.import'), ['berkas' => $file])->assertForbidden();
    }

    public function test_tabel_belum_ada_mengembalikan_halaman_tidak_tersedia(): void
    {
        $user = $this->admin();

        Schema::drop('system_settings');

        $this->actingAs($user)->get(route('admin.system_settings.export'))
            ->assertOk()
            ->assertViewIs('admin.system-settings.unavailable');

        $file = UploadedFile::fake()->createWithContent('pengaturan.json', json_encode([
            'format' => 'sip-magang-pengaturan',
            'versi' => 1,
            'dibuat' => now()->toIso8601String(),
            'pengaturan' => [],
            'pejabat' => [],
        ]));

        $this->actingAs($user)->post(route('admin.system_settings.import'), ['berkas' => $file])
            ->assertOk()
            ->assertViewIs('admin.system-settings.unavailable');
    }
}
