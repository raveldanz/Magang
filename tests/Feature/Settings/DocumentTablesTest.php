<?php

namespace Tests\Feature\Settings;

use App\Models\Application;
use App\Models\DocumentLogo;
use App\Models\DocumentSnapshot;
use App\Models\Placement;
use App\Models\Signatory;
use App\Models\University;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

class DocumentTablesTest extends TestCase
{
    use DocumentFixtures, RefreshDatabase;

    public function test_migrasi_mengisi_enam_logo_sertifikat_dan_dua_logo_transkrip_sesuai_urutan(): void
    {
        $sertifikat = DocumentLogo::where('document', 'sertifikat')->orderBy('sort')->get();
        $this->assertCount(6, $sertifikat);
        $this->assertSame(
            [
                'images/certificates/logo_surabaya.png',
                'images/certificates/logo_dispusip.png',
                'images/certificates/logo_berakhlak.png',
                'images/certificates/logo_bangga_melayani.png',
                'images/certificates/logo_zona_integritas.png',
                'images/certificates/logo_surabaya_wordmark.png',
            ],
            $sertifikat->pluck('path')->all()
        );
        $this->assertSame(
            [
                'Pemerintah Kota Surabaya',
                'Dispusip Kota Surabaya',
                'BerAKHLAK',
                'Bangga Melayani Bangsa',
                'Zona Integritas',
                'Surabaya City of Heroes',
            ],
            $sertifikat->pluck('alt')->all()
        );
        $this->assertSame([40, 40, 30, 34, 30, 27], $sertifikat->pluck('height_px')->all());
        $this->assertTrue($sertifikat->last()->separator_before);
        $this->assertSame(
            [false, false, false, false, false, true],
            $sertifikat->pluck('separator_before')->all()
        );
        $this->assertTrue($sertifikat->every(fn ($logo) => $logo->source === 'bawaan' && $logo->visible));

        $transkrip = DocumentLogo::where('document', 'transkrip')->orderBy('sort')->get();
        $this->assertCount(2, $transkrip);
        $this->assertSame(
            ['images/certificates/logo_surabaya.png', 'images/certificates/logo_dispusip.png'],
            $transkrip->pluck('path')->all()
        );
        $this->assertSame(
            ['Pemerintah Kota Surabaya', 'Dinas Perpustakaan dan Kearsipan'],
            $transkrip->pluck('alt')->all()
        );
        $this->assertSame([44, 44], $transkrip->pluck('height_px')->all());

        $this->assertCount(6, DocumentLogo::DEFAULTS['sertifikat']);
        $this->assertCount(2, DocumentLogo::DEFAULTS['transkrip']);
    }

    public function test_sertifikat_dan_surat_yang_sudah_terbit_mendapat_salinan_legacy(): void
    {
        $placement = $this->makeCompletedPlacement();

        $unit = $this->makeAgencyUnit();
        $univ = University::create([
            'name' => 'Universitas Lain Contoh',
            'evaluation_scheme' => 'mentor_only',
        ]);
        $student = $this->makeStudent($univ, 'Peserta Contoh Dua', '0000000099', 'peserta.dua.surat@example.test');
        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => 'accepted',
            'start_date' => '2026-12-01',
            'end_date' => '2027-01-31',
        ]);

        $this->assertSame(0, DocumentSnapshot::count());

        $migration = require database_path('migrations/2026_12_01_000100_create_document_settings_tables.php');
        $migration::backfillLegacySnapshots();

        // 3 salinan: sertifikat untuk placement (dari application 'completed' miliknya),
        // surat untuk application 'completed' yang sama, dan surat untuk application 'accepted' terpisah.
        $this->assertSame(3, DocumentSnapshot::count());

        $certificateSnapshot = DocumentSnapshot::where('kind', 'sertifikat')
            ->where('documentable_type', Placement::class)
            ->where('documentable_id', $placement->id)
            ->first();
        $this->assertNotNull($certificateSnapshot);
        $this->assertSame(['versi' => 1, 'legacy' => true], $certificateSnapshot->data);

        $letterSnapshot = DocumentSnapshot::where('kind', 'surat')
            ->where('documentable_type', Application::class)
            ->where('documentable_id', $application->id)
            ->first();
        $this->assertNotNull($letterSnapshot);
        $this->assertSame(['versi' => 1, 'legacy' => true], $letterSnapshot->data);

        // Re-running must not create duplicates (insertOrIgnore on the unique key).
        $migration::backfillLegacySnapshots();
        $this->assertSame(3, DocumentSnapshot::count());
    }

    public function test_pejabat_aktif_mengutamakan_plt_dalam_masa_tugas(): void
    {
        $today = Carbon::parse('2026-12-01');
        Carbon::setTestNow($today);

        Signatory::create([
            'name' => 'Pejabat Tetap',
            'position' => 'Kepala Dinas',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'ends_on' => null,
        ]);

        $plt = Signatory::create([
            'name' => 'Pejabat Pelaksana Tugas',
            'position' => 'Sekretaris',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => true,
            'starts_on' => '2026-11-01',
            'ends_on' => '2026-12-31',
        ]);

        $active = Signatory::activeFor('sertifikat', $today);

        $this->assertNotNull($active);
        $this->assertSame($plt->id, $active->id);

        Carbon::setTestNow();
    }

    public function test_pejabat_yang_sudah_lewat_masa_tugas_tidak_aktif(): void
    {
        $today = Carbon::parse('2026-12-01');
        Carbon::setTestNow($today);

        Signatory::create([
            'name' => 'Pejabat Lama',
            'position' => 'Kepala Dinas',
            'documents' => ['sertifikat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-06-30',
        ]);

        $active = Signatory::activeFor('sertifikat', $today);

        $this->assertNull($active);

        Carbon::setTestNow();
    }

    public function test_pejabat_tidak_aktif_untuk_jenis_dokumen_lain(): void
    {
        $today = Carbon::parse('2026-12-01');
        Carbon::setTestNow($today);

        Signatory::create([
            'name' => 'Pejabat Surat Saja',
            'position' => 'Sekretaris',
            'documents' => ['surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'ends_on' => null,
        ]);

        $this->assertNull(Signatory::activeFor('sertifikat', $today));
        $this->assertNotNull(Signatory::activeFor('surat', $today));

        Carbon::setTestNow();
    }

    public function test_document_logo_url_mengikuti_sumber_bawaan_atau_unggahan(): void
    {
        $bawaan = DocumentLogo::where('source', 'bawaan')->first();
        $this->assertSame(asset($bawaan->path), $bawaan->url());

        $unggahan = DocumentLogo::create([
            'document' => 'sertifikat',
            'source' => 'unggahan',
            'path' => 'document-logos/contoh.png',
            'alt' => 'Contoh',
            'height_px' => 40,
            'sort' => 99,
        ]);

        $this->assertSame(asset('storage/document-logos/contoh.png'), $unggahan->url());
    }

    public function test_gagal_aman_saat_tabel_belum_ada(): void
    {
        Schema::dropIfExists('document_logos');

        $this->assertTrue(DocumentLogo::forDocument('sertifikat', Carbon::now())->isEmpty());
    }
}
