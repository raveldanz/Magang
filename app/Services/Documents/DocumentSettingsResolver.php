<?php

namespace App\Services\Documents;

use App\Models\Application;
use App\Models\DocumentLogo;
use App\Models\DocumentSnapshot;
use App\Models\Placement;
use App\Models\Signatory;
use App\Support\Setting;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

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
        $snapshot = DocumentSnapshot::where('documentable_type', Placement::class)
            ->where('documentable_id', $placement->id)
            ->where('kind', 'sertifikat')
            ->first();

        if ($snapshot) {
            return $this->fromSnapshot($snapshot);
        }

        $certificate = $placement->certificate ?? $placement->certificate()->first();

        if ($certificate && $certificate->approval_status === 'approved') {
            return $this->captureSafely($placement, 'sertifikat', $certificate->issued_at ?? now());
        }

        return $this->current('sertifikat', now());
    }

    public function forLetter(Application $application): DocumentSettings
    {
        $snapshot = DocumentSnapshot::where('documentable_type', Application::class)
            ->where('documentable_id', $application->id)
            ->where('kind', 'surat')
            ->first();

        if ($snapshot) {
            return $this->fromSnapshot($snapshot);
        }

        $status = $application->status instanceof \BackedEnum ? $application->status->value : $application->status;

        if (in_array($status, ['accepted', 'active', 'completed'], true)) {
            return $this->captureSafely($application, 'surat', now());
        }

        return $this->current('surat', now());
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

            return $this->current($kind, $date);
        }
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    public function current(string $kind, CarbonInterface $date, array $overrides = []): DocumentSettings
    {
        $modeKey = $kind === 'sertifikat' ? 'dokumen.pengesahan.sertifikat' : 'dokumen.pengesahan.surat';
        $mode = $overrides[$modeKey] ?? Setting::get($modeKey);

        $signatoryModel = Signatory::activeFor($kind, $date);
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
                'data' => $this->current($kind, $date)->toArray(),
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
