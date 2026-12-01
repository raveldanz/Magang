<?php

namespace Tests\Feature\Settings;

use App\Models\DocumentSnapshot;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/**
 * Redaksi sertifikat dan surat (judul, narasi, paragraf) bisa diubah lewat pengaturan sistem,
 * dengan isian {kurung} dibatasi menurut templat dan tetap aman dari suntikan HTML.
 */
class TemplateSettingsTest extends TestCase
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

    public function test_templat_dengan_isian_tak_dikenal_ditolak(): void
    {
        $user = $this->superAdmin();
        $service = app(SystemSettings::class);

        try {
            $service->save(['dokumen.redaksi.surat_penutup' => 'Hormat kami, {entah}'], $user);
            $this->fail('Seharusnya melempar ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('settings.dokumen.redaksi.surat_penutup', $e->errors());
            $this->assertSame(
                'Isian {entah} tidak dikenal. Isian yang bisa dipakai: tidak ada.',
                $e->errors()['settings.dokumen.redaksi.surat_penutup'][0]
            );
        }

        try {
            $service->save(['dokumen.redaksi.surat_pembuka' => 'Teks {salah} dan {instansi}'], $user);
            $this->fail('Seharusnya melempar ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('settings.dokumen.redaksi.surat_pembuka', $e->errors());
            $this->assertSame(
                'Isian {salah} tidak dikenal. Isian yang bisa dipakai: jenis_kegiatan, jenis_lembaga, instansi, sasaran.',
                $e->errors()['settings.dokumen.redaksi.surat_pembuka'][0]
            );
        }
    }

    public function test_templat_dengan_isian_dikenal_diterima(): void
    {
        $user = $this->superAdmin();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.redaksi.surat_pembuka' => 'Teks {instansi} dan {sasaran}'], $user);

        $this->assertSame('Teks {instansi} dan {sasaran}', $service->get('dokumen.redaksi.surat_pembuka'));
    }

    public function test_redaksi_baru_tampil_di_surat_belum_terbit_dan_tebal_berfungsi(): void
    {
        $user = $this->superAdmin();
        $service = app(SystemSettings::class);

        $service->save([
            'dokumen.redaksi.surat_pembuka' => 'Pembuka contoh untuk **{instansi}** saja.',
        ], $user);

        $application = $this->makeAcceptedApplication();
        DocumentSnapshot::query()->delete();

        $response = $this->actingAs($user)->get(route('admin.applications.letter', $application->id));

        $response->assertOk();
        $response->assertSee('Pembuka contoh untuk', false);
        $response->assertSee('Pembuka contoh untuk <strong>Dinas Perpustakaan dan Kearsipan</strong> saja.', false);
        $response->assertDontSee('Menindaklanjuti surat permohonan izin');
    }

    public function test_isian_instansi_di_narasi_sertifikat_diganti_nama_instansi(): void
    {
        $user = $this->superAdmin();
        app(SystemSettings::class)->save([
            'dokumen.redaksi.sertifikat_narasi' => 'Narasi untuk {instansi} saja',
        ], $user);

        $placement = $this->makeCompletedPlacement();
        DocumentSnapshot::query()->delete();

        $response = $this->actingAs($user)->get(route('admin.certificates.show', $placement->id));

        $response->assertOk();
        $response->assertSee('Narasi untuk Dinas Perpustakaan dan Kearsipan saja', false);
        $response->assertDontSee('{instansi}', false);
    }

    public function test_redaksi_bawaan_menghasilkan_surat_identik(): void
    {
        $application = $this->makeAcceptedApplication();
        DocumentSnapshot::query()->delete();

        $response = $this->actingAs($this->superAdmin())->get(route('admin.applications.letter', $application->id));

        $response->assertOk();
        $response->assertSee('Menindaklanjuti surat permohonan izin Praktik Kerja Magang dari Universitas Saudara, bersama ini disampaikan bahwa Pemerintah Kota Surabaya melalui Dinas Perpustakaan dan Kearsipan menyetujui / menerima peserta magang berikut:', false);
        $response->assertSee('Demikian surat pemberitahuan ini disampaikan untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerja samanya, diucapkan terima kasih.', false);
    }
}
