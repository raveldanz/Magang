<?php

namespace App\Services\Documents;

use App\Models\DocumentLogo;
use App\Settings\SettingRegistry;
use App\Support\Grade;

/**
 * Potret pengaturan dokumen (sertifikat/surat) yang dipakai untuk menampilkan ATAU membuat
 * salinan saat terbit. "legacy" menandai dokumen yang terbit sebelum modul pengaturan ini ada:
 * tetap memakai keluaran bawaan lama meski pengaturan terbaru berbeda.
 */
final class DocumentSettings
{
    public const SIGNATURE_MODES = ['tte_qr', 'basah', 'gabungan'];

    /**
     * @param  array{name:string,position:string,rank:?string,nip:?string,mandate_text:?string,is_acting:bool,signature_path:?string,stamp_path:?string}|null  $signatory
     * @param  array<string, list<array<string, mixed>>>  $logos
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
        public readonly ?string $gradeScale = null,
        public readonly bool $showPhoto = false,
        public readonly bool $showProject = false,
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
        $logos = is_array($data['logos'] ?? null) ? $data['logos'] : null;

        return new self(
            mode: is_string($data['mode'] ?? null) ? $data['mode'] : 'tte_qr',
            signatory: is_array($data['signatory'] ?? null) ? $data['signatory'] : null,
            logos: $logos === null ? self::defaultLogos() : self::resolveLogoUrls($logos),
            // Salinan yang tidak memuat suatu kunci teks memakai teks bawaan, bukan galat kunci hilang.
            texts: array_merge(
                app(SettingRegistry::class)->defaults(),
                is_array($data['texts'] ?? null) ? $data['texts'] : []
            ),
            contact: (string) ($data['contact'] ?? ''),
            showTranscript: (bool) ($data['showTranscript'] ?? true),
            showScores: (bool) ($data['showScores'] ?? true),
            paper: (string) ($data['paper'] ?? 'A4'),
            verifyDetail: (string) ($data['verifyDetail'] ?? 'lengkap'),
            legacy: (bool) ($data['legacy'] ?? false),
            gradeScale: Grade::parseThresholds($data['gradeScale'] ?? null) !== null ? $data['gradeScale'] : null,
            // Salinan sebelum B15 tidak memuat kunci ini: tetap tanpa foto dan judul proyek.
            showPhoto: (bool) ($data['showPhoto'] ?? false),
            showProject: (bool) ($data['showProject'] ?? false),
        );
    }

    /** @return array<string, int> */
    public function gradeThresholds(): array
    {
        return Grade::parseThresholds($this->gradeScale) ?? Grade::DEFAULT_THRESHOLDS;
    }

    /**
     * Mode pengesahan yang dikenali; nilai lain diperlakukan sebagai TTE ber-QR (perilaku bawaan).
     */
    public function signatureMode(): string
    {
        return in_array($this->mode, self::SIGNATURE_MODES, true) ? $this->mode : 'tte_qr';
    }

    /**
     * Data penandatangan untuk blok pengesahan. Tanpa pejabat aktif pada salinan, data lama
     * ($fallback, dari tema sertifikat atau profil instansi) dipakai apa adanya.
     *
     * @param  array{name:?string,position:?string,rank:?string,nip:?string,mandate:?string}  $fallback
     * @return array{name:?string,position:?string,rank:?string,nip:?string,mandate:?string,signature_path:?string,stamp_path:?string,from_signatory:bool}
     */
    public function signer(array $fallback): array
    {
        if ($this->signatory === null) {
            return $fallback + ['signature_path' => null, 'stamp_path' => null, 'from_signatory' => false];
        }

        $value = fn (string $key): ?string => isset($this->signatory[$key]) && trim((string) $this->signatory[$key]) !== ''
            ? trim((string) $this->signatory[$key])
            : null;

        $position = (string) $value('position');
        if (! empty($this->signatory['is_acting']) && ! preg_match('/^plt\b/i', $position)) {
            $position = 'Plt. '.$position;
        }

        return [
            'name' => $value('name'),
            'position' => $position,
            'rank' => $value('rank'),
            'nip' => $value('nip'),
            'mandate' => $value('mandate_text'),
            'signature_path' => $value('signature_path'),
            'stamp_path' => $value('stamp_path'),
            'from_signatory' => true,
        ];
    }

    /**
     * URL logo dihitung saat tampil (APP_URL berbeda antara localhost dan demo LAN), jadi salinan
     * hanya menyimpan sumber dan jalur relatif.
     */
    public static function logoUrl(string $source, string $path): string
    {
        return $source === 'unggahan' ? asset('storage/'.$path) : asset($path);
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
            'logos' => self::stripLogoUrls($this->logos),
            'texts' => $this->texts,
            'contact' => $this->contact,
            'showTranscript' => $this->showTranscript,
            'showScores' => $this->showScores,
            'paper' => $this->paper,
            'verifyDetail' => $this->verifyDetail,
            'legacy' => $this->legacy,
            'gradeScale' => $this->gradeScale,
            'showPhoto' => $this->showPhoto,
            'showProject' => $this->showProject,
        ];
    }

    /**
     * @param  array<string, mixed>  $logos
     * @return array<string, list<array<string, mixed>>>
     */
    private static function resolveLogoUrls(array $logos): array
    {
        $resolved = [];

        foreach (['sertifikat', 'transkrip'] as $document) {
            $items = is_array($logos[$document] ?? null) ? $logos[$document] : [];
            $resolved[$document] = [];

            foreach ($items as $item) {
                if (! is_array($item)) {
                    continue;
                }

                // Salinan lama menyimpan 'url' absolut; tetap terbaca bila tidak ada jalur relatif.
                if (isset($item['path']) && is_string($item['path'])) {
                    $item['url'] = self::logoUrl((string) ($item['source'] ?? 'bawaan'), $item['path']);
                }

                $resolved[$document][] = $item + ['url' => '', 'alt' => '', 'height_px' => 40, 'separator_before' => false];
            }
        }

        return $resolved;
    }

    /**
     * @param  array<string, mixed>  $logos
     * @return array<string, mixed>
     */
    private static function stripLogoUrls(array $logos): array
    {
        return array_map(
            fn ($items) => array_map(function ($item) {
                if (isset($item['path'])) {
                    unset($item['url']);
                }

                return $item;
            }, $items),
            $logos
        );
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    private static function defaultLogos(): array
    {
        $logos = [];

        foreach (DocumentLogo::DEFAULTS as $document => $items) {
            $logos[$document] = array_map(fn (array $item) => [
                'source' => 'bawaan',
                'path' => $item['path'],
                'url' => self::logoUrl('bawaan', $item['path']),
                'alt' => $item['alt'],
                'height_px' => $item['height_px'],
                'separator_before' => $item['separator_before'] ?? false,
            ], $items);
        }

        return $logos;
    }
}
