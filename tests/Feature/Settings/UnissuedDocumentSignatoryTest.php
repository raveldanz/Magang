<?php

namespace Tests\Feature\Settings;

use App\Models\Signatory;
use App\Services\Documents\DocumentSettingsResolver;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dokumen yang belum disahkan selalu mengikuti pengaturan saat ini, termasuk pejabat penandatangan,
 * walaupun tanggal terbitnya (mis. sertifikat revisi) jatuh sebelum pejabat itu mulai menjabat.
 */
class UnissuedDocumentSignatoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanggal_terbit_lama_memakai_pejabat_yang_aktif_hari_ini(): void
    {
        Carbon::setTestNow('2026-12-09 10:00:00');
        Signatory::create([
            'name' => 'Pejabat Baru',
            'position' => 'Kepala Bidang Contoh',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-12-01',
        ]);

        $resolver = app(DocumentSettingsResolver::class);
        $signer = $resolver->current('sertifikat', Carbon::parse('2026-11-12'))
            ->signer(['name' => 'Pejabat Lama', 'position' => null, 'rank' => null, 'nip' => null, 'mandate' => null]);

        $this->assertSame('Pejabat Baru', $signer['name']);
        $this->assertTrue($signer['from_signatory']);

        Carbon::setTestNow();
    }

    public function test_pejabat_yang_aktif_pada_tanggal_terbit_tetap_diutamakan(): void
    {
        Carbon::setTestNow('2026-12-09 10:00:00');
        Signatory::create([
            'name' => 'Pejabat November', 'position' => 'Sekretaris', 'documents' => ['sertifikat'],
            'is_acting' => false, 'starts_on' => '2026-11-01', 'ends_on' => '2026-11-30',
        ]);
        Signatory::create([
            'name' => 'Pejabat Desember', 'position' => 'Sekretaris', 'documents' => ['sertifikat'],
            'is_acting' => false, 'starts_on' => '2026-12-01',
        ]);

        $signer = app(DocumentSettingsResolver::class)->current('sertifikat', Carbon::parse('2026-11-12'))
            ->signer(['name' => 'Pejabat Lama', 'position' => null, 'rank' => null, 'nip' => null, 'mandate' => null]);

        $this->assertSame('Pejabat November', $signer['name']);

        Carbon::setTestNow();
    }
}
