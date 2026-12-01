<?php

namespace App\Services\Documents;

use App\Models\DocumentLogo;
use App\Settings\SettingRegistry;

/**
 * Potret pengaturan dokumen (sertifikat/surat) yang dipakai untuk menampilkan ATAU membuat
 * salinan saat terbit. "legacy" menandai dokumen yang terbit sebelum modul pengaturan ini ada:
 * tetap memakai keluaran bawaan lama meski pengaturan terbaru berbeda.
 */
final class DocumentSettings
{
    /**
     * @param  array{name:string,position:string,rank:?string,nip:?string,mandate_text:?string,is_acting:bool,signature_path:?string,stamp_path:?string}|null  $signatory
     * @param  array{sertifikat: list<array{url:string,alt:string,height_px:int,separator_before:bool}>, transkrip: list<array{url:string,alt:string,height_px:int,separator_before:bool}>}  $logos
     * @param  array<string, mixed>  $texts
     */
    public function __construct(
        public readonly string $mode,
        public readonly ?array $signatory,
        public readonly array $logos,
        public readonly array $texts,
        public readonly string $contact,
        public readonly bool $showTranscript,
        public readonly bool $showScores,
        public readonly string $paper,
        public readonly string $verifyDetail,
        public readonly bool $legacy,
    ) {}

    public static function legacy(string $kind): self
    {
        $registry = app(SettingRegistry::class);
        $defaults = $registry->defaults();

        return new self(
            mode: $defaults['dokumen.pengesahan.'.$kind] ?? 'tte_qr',
            signatory: null,
            logos: self::defaultLogos(),
            texts: $defaults,
            contact: $defaults['dokumen.surat.narahubung'] ?? '',
            showTranscript: $defaults['dokumen.sertifikat.tampil_transkrip'] ?? true,
            showScores: $defaults['dokumen.sertifikat.tampil_nilai_angka'] ?? true,
            paper: $defaults['dokumen.kertas'] ?? 'A4',
            verifyDetail: $defaults['dokumen.cek_keaslian.rincian'] ?? 'lengkap',
            legacy: true,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            mode: $data['mode'],
            signatory: $data['signatory'] ?? null,
            logos: $data['logos'] ?? self::defaultLogos(),
            texts: $data['texts'] ?? [],
            contact: $data['contact'] ?? '',
            showTranscript: $data['showTranscript'] ?? true,
            showScores: $data['showScores'] ?? true,
            paper: $data['paper'] ?? 'A4',
            verifyDetail: $data['verifyDetail'] ?? 'lengkap',
            legacy: $data['legacy'] ?? false,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'versi' => 1,
            'mode' => $this->mode,
            'signatory' => $this->signatory,
            'logos' => $this->logos,
            'texts' => $this->texts,
            'contact' => $this->contact,
            'showTranscript' => $this->showTranscript,
            'showScores' => $this->showScores,
            'paper' => $this->paper,
            'verifyDetail' => $this->verifyDetail,
            'legacy' => $this->legacy,
        ];
    }

    /**
     * @return array{sertifikat: list<array{url:string,alt:string,height_px:int,separator_before:bool}>, transkrip: list<array{url:string,alt:string,height_px:int,separator_before:bool}>}
     */
    private static function defaultLogos(): array
    {
        $logos = [];

        foreach (DocumentLogo::DEFAULTS as $document => $items) {
            $logos[$document] = array_map(fn (array $item) => [
                'url' => asset($item['path']),
                'alt' => $item['alt'],
                'height_px' => $item['height_px'],
                'separator_before' => $item['separator_before'] ?? false,
            ], $items);
        }

        return $logos;
    }
}
