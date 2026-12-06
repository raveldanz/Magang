<?php

namespace App\Support;

use App\Services\Settings\SystemSettings;
use Illuminate\Container\Container;

class Grade
{
    public const SETTING_KEY = 'penilaian.huruf_mutu.batas';

    public const DEFAULT_THRESHOLDS = ['A' => 85, 'AB' => 75, 'B' => 65, 'BC' => 55, 'C' => 40, 'E' => 0];

    public const DEFAULT_PREDICATES = [
        'A' => 'Dengan Pujian (Sangat Memuaskan)',
        'AB' => 'Sangat Baik',
        'B' => 'Sangat Baik',
        'BC' => 'Baik',
        'C' => 'Baik',
        'E' => 'Kurang / Mengulang',
    ];

    /** @return array<string, string> */
    public static function predicates(): array
    {
        $predicates = self::DEFAULT_PREDICATES;
        foreach ($predicates as $letter => $default) {
            $text = Setting::get('penilaian.predikat.'.strtolower($letter));
            $predicates[$letter] = is_string($text) && trim($text) !== '' ? trim($text) : $default;
        }

        return $predicates;
    }

    /** @return array<string, int> */
    public static function thresholds(): array
    {
        if (! Container::getInstance()->bound(SystemSettings::class)) {
            return self::DEFAULT_THRESHOLDS;
        }

        return self::parseThresholds(Setting::get(self::SETTING_KEY)) ?? self::DEFAULT_THRESHOLDS;
    }

    /** @return array<string, int>|null */
    public static function parseThresholds(mixed $value): ?array
    {
        if (! is_string($value)) {
            return null;
        }

        $parts = array_map('trim', explode(',', $value));
        $letters = array_keys(array_slice(self::DEFAULT_THRESHOLDS, 0, -1));
        if (count($parts) !== count($letters)) {
            return null;
        }

        $thresholds = [];
        $previous = 101;
        foreach ($letters as $index => $letter) {
            $threshold = filter_var($parts[$index], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
            if ($threshold === false || $threshold >= $previous) {
                return null;
            }

            $thresholds[$letter] = $previous = $threshold;
        }

        return $thresholds + ['E' => 0];
    }

    /** @param array<string, int> $thresholds */
    public static function formatThresholds(array $thresholds): string
    {
        return implode(', ', array_slice($thresholds, 0, -1));
    }

    /** @param array<string, int>|null $thresholds */
    public static function letter(?float $score, ?array $thresholds = null): string
    {
        if ($score === null) {
            return '-';
        }

        foreach ($thresholds ?? self::thresholds() as $letter => $minimum) {
            if ($score >= $minimum) {
                return $letter;
            }
        }

        return 'E';
    }

    /**
     * @param  array<string, int>  $thresholds
     * @return array<string, string>
     */
    public static function rangeLabels(array $thresholds): array
    {
        $ranges = [];
        $previous = null;
        foreach ($thresholds as $letter => $minimum) {
            $ranges[$letter] = match (true) {
                $previous === null => '≥ '.$minimum,
                $letter === 'E' => '< '.$previous,
                default => $minimum.'–'.($previous - 1).',99',
            };
            $previous = $minimum;
        }

        return $ranges;
    }

    /**
     * Alias untuk letter($score)
     */
    public static function fromScore(?float $score): string
    {
        return self::letter($score);
    }

    /**
     * Label predikat verbal lengkap sesuai huruf mutu.
     */
    public static function label(?float $score): string
    {
        $letter = self::letter($score);

        return match ($letter) {
            'A' => 'A (Sangat Baik / Unggul)',
            'AB' => 'AB (Baik Sekali)',
            'B' => 'B (Baik)',
            'BC' => 'BC (Cukup Baik)',
            'C' => 'C (Cukup)',
            'E' => 'E (Tidak Lulus)',
            default => '-',
        };
    }
}
