<?php

namespace App\Support;

use App\Models\User;

final class FinalReportPolicy
{
    public const FORMAT_KEY = 'laporan.akhir.format';

    public const MAX_MB_KEY = 'laporan.akhir.maks_mb';

    public const REQUIRED_COLLEGE_KEY = 'laporan.akhir.mahasiswa.wajib';

    public const REQUIRED_SCHOOL_KEY = 'laporan.akhir.siswa.wajib';

    public const DEFAULT_MAX_MB = 5;

    public const MAX_CONFIGURABLE_MB = 100;

    public const FORMATS = ['pdf' => 'PDF', 'docx' => 'DOCX', 'pdf,docx' => 'PDF atau DOCX'];

    public static function required(?User $student): bool
    {
        $college = self::requiredForSchool(false);
        $school = self::requiredForSchool(true);
        if ($college === $school) {
            return $college;
        }

        return $student?->studentProfile?->isSchoolStudent() ? $school : $college;
    }

    public static function requiredForSchool(bool $school): bool
    {
        return Setting::get($school ? self::REQUIRED_SCHOOL_KEY : self::REQUIRED_COLLEGE_KEY) !== false;
    }

    private function format(): string
    {
        $format = Setting::get(self::FORMAT_KEY);

        return is_string($format) && isset(self::FORMATS[$format]) ? $format : 'pdf';
    }

    /** @return list<string> */
    public function extensions(): array
    {
        return explode(',', $this->format());
    }

    public function formatLabel(): string
    {
        return self::FORMATS[$this->format()];
    }

    public function accept(): string
    {
        return '.'.implode(',.', $this->extensions());
    }

    public function maxMb(): int
    {
        $configured = Setting::get(self::MAX_MB_KEY);
        if (! is_int($configured) || $configured < 1 || $configured > self::MAX_CONFIGURABLE_MB) {
            return self::DEFAULT_MAX_MB;
        }

        return $configured;
    }

    public function maxKb(): int
    {
        return $this->maxMb() * 1024;
    }

    /** @return list<string> */
    public function rules(bool $required): array
    {
        return [$required ? 'required' : 'nullable', 'file', 'mimes:'.$this->format(), 'max:'.$this->maxKb()];
    }
}
