<?php

namespace App\Support;

final class ParticipantDocumentPolicy
{
    public const DOCUMENTS = [
        'surat_pengantar' => 'Surat pengantar',
        'proposal_kampus' => 'Proposal',
        'cv' => 'CV',
        'id_card' => 'KTM/KTP atau kartu identitas',
    ];

    /**
     * Berkas pribadi tambahan yang bawaannya tidak diminta. Baru tampil di profil dan pengajuan
     * bila Super Admin mencentang "Tampilkan" pada jalur tersebut.
     */
    public const OPTIONAL_DOCUMENTS = [
        'transkrip' => 'Transkrip nilai atau rapor',
    ];

    public const FORMATS = [
        'pdf' => 'PDF',
        'jpg,jpeg' => 'JPG',
        'png' => 'PNG',
        'jpg,jpeg,png' => 'JPG atau PNG',
        'pdf,jpg,jpeg' => 'PDF atau JPG',
        'pdf,png' => 'PDF atau PNG',
        'pdf,jpg,jpeg,png' => 'PDF, JPG atau PNG',
    ];

    public function __construct(private readonly bool $school) {}

    public function required(string $field): bool
    {
        return $this->enabled($field) && (bool) $this->setting($field, 'wajib');
    }

    /** Berkas tetap selalu aktif; berkas tambahan hanya bila dicentang tampil. */
    public function enabled(string $field): bool
    {
        return ! array_key_exists($field, self::OPTIONAL_DOCUMENTS) || (bool) $this->setting($field, 'tampil');
    }

    public static function defaultFormat(string $field): string
    {
        return $field === 'id_card' ? 'pdf,jpg,jpeg,png' : 'pdf';
    }

    public static function serverLimitKb(): int
    {
        $limits = array_filter([UploadLimits::phpFileMaxKb(), UploadLimits::phpPostMaxKb()]);

        return $limits === [] ? PHP_INT_MAX : min($limits);
    }

    public function maxKb(string $field): int
    {
        return min((int) $this->setting($field, 'maks_mb') * 1024, self::serverLimitKb());
    }

    private function format(string $field): string
    {
        $format = $this->setting($field, 'format');

        return isset(self::FORMATS[$format]) ? $format : self::defaultFormat($field);
    }

    /** @return list<string> */
    public function extensions(string $field): array
    {
        return explode(',', $this->format($field));
    }

    public function formatLabel(string $field): string
    {
        return self::FORMATS[$this->format($field)];
    }

    public function accept(string $field): string
    {
        return '.'.implode(',.', $this->extensions($field));
    }

    public function rule(string $field, bool $required): string
    {
        return ($required ? 'required' : 'nullable').'|file|mimes:'.$this->format($field).'|max:'.$this->maxKb($field);
    }

    private function setting(string $field, string $property): mixed
    {
        $track = $this->school ? 'siswa' : 'mahasiswa';

        return Setting::get("pendaftaran.berkas.{$track}.{$field}.{$property}");
    }
}
