<?php

namespace App\Services\Documents;

use App\Models\Application;
use App\Models\DocumentLogo;
use App\Models\DocumentSnapshot;
use App\Models\Placement;
use App\Models\Signatory;
use App\Support\Grade;
use App\Support\Setting;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Titik baca tunggal pengaturan dokumen: dokumen yang sudah punya salinan (dibuat saat terbit)
 * selalu memakai isi salinannya, apa pun pengaturan saat ini — dokumen yang belum terbit memakai
 * pengaturan saat ini (current). Jaring pengaman di forCertificate()/forLetter() membuat salinan
 * saat itu juga untuk dokumen yang sudah terbit lewat jalur yang melewati observer (query builder).
 */
class DocumentSettingsResolver
{
    public function forCertificate(Placement $placement): DocumentSettings
    {
        try {
            $snapshot = $this->findSnapshot(Placement::class, $placement->id, 'sertifikat');
        } catch (\Throwable $e) {
            // Tabel salinan belum ada (basis data belum dimigrasi): tampilkan dokumen dengan perilaku lama.
            return DocumentSettings::legacy('sertifikat');
        }

        if ($snapshot) {
            return $this->fromSnapshot($snapshot);
        }

        $certificate = $placement->certificate ?? $placement->certificate()->first();

        // Tanggal yang sama dengan yang dipakai pengamat saat sertifikat disahkan, supaya
        // pratinjau sebelum persetujuan sama dengan dokumen yang akhirnya terbit.
        $date = $certificate?->issued_at ?? now();

        if ($certificate && $certificate->approval_status === 'approved') {
            return $this->captureSafely($placement, 'sertifikat', $date);
        }

        return $this->current('sertifikat', $date, placement: $placement);
    }

    public function forLetter(Application $application): DocumentSettings
    {
        try {
            $snapshot = $this->findSnapshot(Application::class, $application->id, 'surat');
        } catch (\Throwable $e) {
            return DocumentSettings::legacy('surat');
        }

        if ($snapshot) {
            return $this->fromSnapshot($snapshot);
        }

        $status = $application->status instanceof \BackedEnum ? $application->status->value : $application->status;

        if (in_array($status, ['accepted', 'active', 'completed'], true)) {
            return $this->captureSafely($application, 'surat', now());
        }

        return $this->current('surat', now());
    }

    private ?bool $snapshotsAvailable = null;

    private function findSnapshot(string $type, int $id, string $kind): ?DocumentSnapshot
    {
        // Diperiksa dulu, bukan hanya ditangkap: di PostgreSQL query yang gagal di dalam transaksi
        // membatalkan seluruh transaksi, sehingga query berikutnya ikut gagal.
        $this->snapshotsAvailable ??= Schema::hasTable('document_snapshots');
        if (! $this->snapshotsAvailable) {
            throw new \RuntimeException('Tabel document_snapshots belum ada.');
        }

        return DocumentSnapshot::where('documentable_type', $type)
            ->where('documentable_id', $id)
            ->where('kind', $kind)
            ->first();
    }

    /**
     * Jaring pengaman di jalur baca: bila salinan gagal dibuat, tampilkan dokumen dengan pengaturan
     * saat ini alih-alih menggagalkan halaman.
     */
    private function captureSafely(Model $documentable, string $kind, CarbonInterface $date): DocumentSettings
    {
        try {
            return $this->fromSnapshot($this->capture($documentable, $kind, $date));
        } catch (\Throwable $e) {
            report($e);

            return $this->current($kind, $date, placement: $documentable instanceof Placement ? $documentable : null);
        }
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    public function current(string $kind, CarbonInterface $date, array $overrides = [], ?Placement $placement = null): DocumentSettings
    {
        $modeKey = $kind === 'sertifikat' ? 'dokumen.pengesahan.sertifikat' : 'dokumen.pengesahan.surat';
        $mode = $overrides[$modeKey] ?? Setting::get($modeKey);

        // Tanggal terbit lama (mis. sertifikat revisi) bisa jatuh sebelum pejabat saat ini mulai menjabat:
        // pakai pejabat yang aktif hari ini agar dokumen yang belum sah tidak kehilangan tanda tangan dan stempel.
        $signatoryModel = Signatory::activeFor($kind, $date) ?? Signatory::activeFor($kind, now());
        $signatory = $signatoryModel ? [
            'name' => $signatoryModel->name,
            'position' => $signatoryModel->position,
            'rank' => $signatoryModel->rank,
            'nip' => $signatoryModel->nip,
            'mandate_text' => $signatoryModel->mandate_text,
            'is_acting' => $signatoryModel->is_acting,
            'signature_path' => $signatoryModel->signature_path,
            'stamp_path' => $signatoryModel->stamp_path,
        ] : null;

        $logos = [];
        foreach (['sertifikat', 'transkrip'] as $document) {
            $logos[$document] = DocumentLogo::forDocument($document, $date)
                ->map(fn (DocumentLogo $logo) => [
                    'source' => $logo->source,
                    'path' => $logo->path,
                    'url' => $logo->url(),
                    'alt' => $logo->alt,
                    'height_px' => $logo->height_px,
                    'separator_before' => $logo->separator_before,
                ])
                ->all();
        }

        $textKeys = [
            'dokumen.redaksi.sertifikat_judul',
            'dokumen.redaksi.sertifikat_subjudul',
            'dokumen.redaksi.sertifikat_narasi',
            'dokumen.redaksi.surat_pembuka',
            'dokumen.redaksi.surat_pelaksanaan',
            'dokumen.redaksi.surat_penutup',
            'dokumen.nomor_surat.mode',
            'dokumen.nomor_surat.pola',
        ];

        $texts = [];
        foreach ($textKeys as $key) {
            $texts[$key] = $overrides[$key] ?? Setting::get($key);
        }

        $gradeScale = null;
        if ($kind === 'sertifikat') {
            $evaluation = $placement?->evaluation;
            $recorded = $evaluation?->recordedGradeThresholds();
            $thresholds = $recorded ?? $evaluation?->appliedGradeThresholds() ?? Grade::thresholds();
            if ($recorded !== null || $thresholds !== Grade::DEFAULT_THRESHOLDS) {
                $gradeScale = Grade::formatThresholds($thresholds);
            }
        }

        return new DocumentSettings(
            mode: $mode,
            signatory: $signatory,
            logos: $logos,
            texts: $texts,
            contact: $overrides['dokumen.surat.narahubung'] ?? Setting::get('dokumen.surat.narahubung'),
            showTranscript: filter_var($overrides['dokumen.sertifikat.tampil_transkrip'] ?? Setting::get('dokumen.sertifikat.tampil_transkrip'), FILTER_VALIDATE_BOOLEAN),
            showScores: filter_var($overrides['dokumen.sertifikat.tampil_nilai_angka'] ?? Setting::get('dokumen.sertifikat.tampil_nilai_angka'), FILTER_VALIDATE_BOOLEAN),
            paper: $overrides['dokumen.kertas'] ?? Setting::get('dokumen.kertas'),
            verifyDetail: $overrides['dokumen.cek_keaslian.rincian'] ?? Setting::get('dokumen.cek_keaslian.rincian'),
            legacy: false,
            gradeScale: $gradeScale,
            showPhoto: filter_var($overrides['dokumen.sertifikat.tampil_foto'] ?? Setting::get('dokumen.sertifikat.tampil_foto'), FILTER_VALIDATE_BOOLEAN),
            showProject: filter_var($overrides['dokumen.sertifikat.tampil_proyek'] ?? Setting::get('dokumen.sertifikat.tampil_proyek'), FILTER_VALIDATE_BOOLEAN),
        );
    }

    public function capture(Model $documentable, string $kind, CarbonInterface $date): DocumentSnapshot
    {
        return DocumentSnapshot::firstOrCreate(
            [
                'documentable_type' => $documentable::class,
                'documentable_id' => $documentable->getKey(),
                'kind' => $kind,
            ],
            [
                'data' => $this->current($kind, $date, placement: $documentable instanceof Placement ? $documentable : null)->toArray(),
            ]
        );
    }

    private function fromSnapshot(DocumentSnapshot $snapshot): DocumentSettings
    {
        $data = $snapshot->data;

        if (! is_array($data)) {
            return DocumentSettings::legacy($snapshot->kind);
        }

        return ($data['legacy'] ?? false)
            ? DocumentSettings::legacy($snapshot->kind)
            : DocumentSettings::fromArray($data);
    }
}
