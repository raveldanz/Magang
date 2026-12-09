<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Signatory;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SignatoryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Dr. Contoh Pejabat, M.Si.',
            'position' => 'Kepala Dinas Contoh',
            'rank' => 'Pembina Utama Muda',
            'nip' => '000000000000000000',
            'mandate_text' => '',
            'is_acting' => '0',
            'documents' => ['sertifikat', 'surat'],
            'starts_on' => '2026-01-01',
            'ends_on' => '',
        ], $override);
    }

    public function test_super_admin_menambah_pejabat_dengan_gambar_tersimpan_privat(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post(route('admin.system_settings.signatories.store'), $this->payload([
            'signature' => UploadedFile::fake()->image('ttd.png', 200, 100)->size(100),
            'stamp' => UploadedFile::fake()->image('stempel.jpg', 200, 200)->size(100),
        ]));

        $response->assertRedirect(route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'pejabat']));

        $signatory = Signatory::firstOrFail();
        $this->assertSame('Dr. Contoh Pejabat, M.Si.', $signatory->name);
        $this->assertMatchesRegularExpression('#^signatures/[0-9a-f-]{36}\.png$#', $signatory->signature_path);
        $this->assertMatchesRegularExpression('#^signatures/[0-9a-f-]{36}\.jpg$#', $signatory->stamp_path);
        Storage::disk('local')->assertExists($signatory->signature_path);
        Storage::disk('local')->assertExists($signatory->stamp_path);
        Storage::disk('public')->assertMissing($signatory->signature_path);
        $this->assertTrue($signatory->hasImages());
        $this->assertDatabaseHas('audit_logs', ['action' => 'SIGNATORY_CREATE']);
    }

    public function test_unggahan_svg_pdf_atau_lebih_dari_1mb_ditolak(): void
    {
        Storage::fake('local');
        $admin = $this->admin();

        $svg = UploadedFile::fake()->createWithContent('ttd.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
        $this->actingAs($admin)->post(route('admin.system_settings.signatories.store'), $this->payload(['signature' => $svg]))
            ->assertSessionHasErrors('signature');

        $pdf = UploadedFile::fake()->create('stempel.pdf', 10, 'application/pdf');
        $this->actingAs($admin)->post(route('admin.system_settings.signatories.store'), $this->payload(['stamp' => $pdf]))
            ->assertSessionHasErrors('stamp');

        $big = UploadedFile::fake()->image('besar.png')->size(1500);
        $this->actingAs($admin)->post(route('admin.system_settings.signatories.store'), $this->payload(['signature' => $big]))
            ->assertSessionHasErrors('signature');

        $this->assertSame(0, Signatory::count());
    }

    public function test_teks_atas_nama_tidak_boleh_berisi_nama_pejabat(): void
    {
        $this->actingAs($this->admin())->post(route('admin.system_settings.signatories.store'), $this->payload([
            'mandate_text' => 'Dr. Contoh Pejabat, M.Si.',
        ]))->assertSessionHasErrors('mandate_text');

        $this->assertSame(0, Signatory::count());
    }

    public function test_gambar_hanya_bisa_dibuka_super_admin(): void
    {
        Storage::fake('local');
        $path = 'signatures/contoh.png';
        Storage::disk('local')->put($path, 'isi-gambar');
        $signatory = Signatory::create([
            'name' => 'Dr. Contoh Pejabat, M.Si.', 'position' => 'Kepala', 'documents' => ['surat'],
            'starts_on' => '2026-01-01', 'signature_path' => $path, 'stamp_path' => $path,
        ]);
        $url = route('admin.system_settings.signatories.image', [$signatory, 'tanda-tangan']);

        $response = $this->actingAs($this->admin())->get($url);
        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));

        $this->actingAs($this->admin())->get(route('admin.system_settings.signatories.image', [$signatory, 'lain']))->assertNotFound();

        $profile = AgencyProfile::create(['agency_name' => 'Dinas Contoh', 'government_name' => 'Pemerintah Contoh', 'signee_name' => 'Contoh', 'signee_nip' => '0', 'signee_position' => 'Kepala', 'city' => 'Surabaya']);
        $dinas = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $profile->id]);
        $this->actingAs($dinas)->get($url)->assertForbidden();

        auth()->logout();
        $this->get($url)->assertRedirect(route('login'));
    }

    public function test_mode_basah_ditolak_bila_pejabat_aktif_tanpa_stempel(): void
    {
        $admin = $this->admin();
        Signatory::create([
            'name' => 'Dr. Contoh Pejabat, M.Si.', 'position' => 'Kepala', 'documents' => ['sertifikat'],
            'starts_on' => '2026-01-01', 'signature_path' => 'signatures/a.png', 'stamp_path' => null,
        ]);

        try {
            app(SystemSettings::class)->save(['dokumen.pengesahan.sertifikat' => 'basah'], $admin);
            $this->fail('Seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertSame(
                'Mode tanda tangan basah butuh pejabat aktif dengan gambar tanda tangan dan stempel. Lengkapi di Dokumen › Pejabat.',
                $e->errors()['settings.dokumen.pengesahan.sertifikat'][0]
            );
        }

        $this->assertSame('tte_qr', app(SystemSettings::class)->get('dokumen.pengesahan.sertifikat'));

        $this->expectException(ValidationException::class);
        app(SystemSettings::class)->save(['dokumen.pengesahan.surat' => 'gabungan'], $admin);
    }

    public function test_mode_basah_diterima_bila_pejabat_aktif_lengkap(): void
    {
        $admin = $this->admin();
        Signatory::create([
            'name' => 'Dr. Contoh Pejabat, M.Si.', 'position' => 'Kepala', 'documents' => ['sertifikat', 'surat'],
            'starts_on' => '2026-01-01', 'signature_path' => 'signatures/a.png', 'stamp_path' => 'signatures/b.png',
        ]);

        $service = app(SystemSettings::class);
        $service->save(['dokumen.pengesahan.sertifikat' => 'basah', 'dokumen.pengesahan.surat' => 'gabungan'], $admin);

        $this->assertSame('basah', $service->get('dokumen.pengesahan.sertifikat'));
        $this->assertSame('gabungan', $service->get('dokumen.pengesahan.surat'));
    }

    public function test_perubahan_pejabat_tercatat_di_riwayat(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.system_settings.signatories.store'), $this->payload())->assertRedirect();
        $signatory = Signatory::firstOrFail();

        $this->actingAs($admin)->put(route('admin.system_settings.signatories.update', $signatory), $this->payload(['name' => 'Dra. Contoh Baru']))
            ->assertRedirect();
        $this->assertSame('Dra. Contoh Baru', $signatory->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.system_settings.signatories.destroy', $signatory))->assertRedirect();
        $this->assertSoftDeleted('signatories', ['id' => $signatory->id]);

        $revisions = SystemSettingRevision::where('key', 'daftar.pejabat')->orderBy('id')->get();
        $this->assertCount(3, $revisions);
        $this->assertNull($revisions[0]->old_value);
        $this->assertSame('Dr. Contoh Pejabat, M.Si.', $revisions[0]->new_value['name']);
        $this->assertSame('Dra. Contoh Baru', $revisions[1]->new_value['name']);
        $this->assertNull($revisions[2]->new_value);
        $this->assertArrayNotHasKey('signature_path', $revisions[0]->new_value);
        $this->assertNotNull($revisions[0]->applied_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'SIGNATORY_UPDATE']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'SIGNATORY_DELETE']);

        // Revisi pejabat tidak pernah dianggap tertunda.
        $this->assertSame(0, app(SystemSettings::class)->applyDue());

        $page = $this->actingAs($admin)->get(route('admin.system_settings.history'));
        $page->assertOk();
        $page->assertSee('Pejabat penandatangan');
        $page->assertDontSee(route('admin.system_settings.revert', $revisions[0]->id), false);

        $this->actingAs($admin)->post(route('admin.system_settings.revert', $revisions[0]->id))->assertSessionHasErrors();
        $this->actingAs($admin)->get(route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'pejabat']))->assertOk();
    }

    public function test_halaman_pejabat_menampilkan_daftar_dan_keterangan(): void
    {
        Signatory::create([
            'name' => 'Dr. Contoh Pejabat, M.Si.', 'position' => 'Kepala', 'documents' => ['surat'], 'is_acting' => true,
            'starts_on' => '2026-01-01', 'signature_path' => 'signatures/a.png', 'stamp_path' => null,
        ]);

        $response = $this->actingAs($this->admin())->get(route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'pejabat']));

        $response->assertOk();
        $response->assertSee('Dr. Contoh Pejabat, M.Si.');
        $response->assertSee('Plt');
        $response->assertSee('Selama belum ada pejabat untuk dokumen ini');
        $response->assertSee('Stempel belum ada');
    }
}
