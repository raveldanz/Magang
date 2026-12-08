<?php

namespace App\Support;

use App\Models\Evaluation;
use App\Models\University;

final class EvaluationAspects
{
    public const MENTOR_KEY = 'penilaian.aspek.mentor';

    public const LECTURER_KEY = 'penilaian.aspek.pembimbing';

    private const MENTOR_UNAFFILIATED = [
        'Kedisiplinan & Tata Tertib Kerja',
        'Kinerja Teknis & Kerjasama Tim',
        'Inisiatif & Laporan Kedinasan',
    ];

    private const LECTURER_UNAFFILIATED = [
        'Penguasaan Materi & Relevansi CPL',
        'Kualitas Laporan Akhir Magang',
        'Sikap, Komunikasi & Etika Bimbingan',
    ];

    /** @return list<string>|null */
    public static function parse(string $value): ?array
    {
        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];
        $names = array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));

        foreach ($names as $name) {
            if (mb_strlen($name) > 150) {
                return null;
            }
        }

        return $names !== [] ? $names : null;
    }

    /** @return list<array{name: string, score: float|int|string|null}> */
    public static function forForm(bool $mentor, ?University $university, ?Evaluation $evaluation): array
    {
        if ($evaluation !== null) {
            $saved = $mentor ? $evaluation->savedMentorComponents() : $evaluation->savedLecturerComponents();
            if ($saved !== []) {
                return array_values($saved);
            }

            $previousScore = $mentor ? $evaluation->nilai_pembimbing : $evaluation->nilai_dosen_calculated;
            if ($previousScore > 0 || $evaluation->final_score > 0 || filled($evaluation->grade)) {
                $legacy = $mentor ? $evaluation->getMentorComponents() : $evaluation->getLecturerComponents();

                return array_values($legacy);
            }
        }

        $key = $mentor ? self::MENTOR_KEY : self::LECTURER_KEY;
        $baseline = array_values($mentor ? University::DEFAULT_DINAS_COMPONENTS : University::DEFAULT_DPL_COMPONENTS);
        $configured = self::parse((string) Setting::get($key)) ?? $baseline;
        if ($university !== null) {
            $names = $mentor ? $university->getDinasComponents($configured) : $university->getDplComponents($configured);
        } else {
            $names = $configured === $baseline
                ? ($mentor ? self::MENTOR_UNAFFILIATED : self::LECTURER_UNAFFILIATED)
                : $configured;
        }

        return array_map(fn (string $name): array => ['name' => $name, 'score' => ''], array_values($names));
    }
}
