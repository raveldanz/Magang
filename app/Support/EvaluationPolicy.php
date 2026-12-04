<?php

namespace App\Support;

use App\Models\Placement;
use App\Models\University;

/**
 * Kebijakan nilai yang berlaku efektif untuk satu peserta.
 *
 * Satu-satunya tempat membaca skema dan bobot penilaian kampus. Bila sakelar
 * `alur.dpl_menilai` di Pengaturan Sistem dimatikan, semua peserta dinilai mentor
 * saja tanpa mengubah nilai mentah kebijakan kampus.
 */
final class EvaluationPolicy
{
    public function __construct(
        public readonly string $scheme,
        public readonly int $weightMentor,
        public readonly int $weightLecturer,
        public readonly bool $requiresAdvisor,
        public readonly string $source,
    ) {}

    public static function for(?University $university, ?Placement $placement = null): self
    {
        if (! self::dplEnabled()) {
            return new self('mentor_only', 100, 0, false, 'global');
        }

        if ($placement?->getAttribute('advisor_waived_at')) {
            return new self('mentor_only', 100, 0, false, 'tanpa_dpl');
        }

        return new self(
            $university->evaluation_scheme ?? 'mentor_only',
            $university ? (int) $university->weight_mentor : 100,
            $university ? (int) $university->weight_lecturer : 0,
            $university ? $university->requiresAdvisor() : true,
            'kampus',
        );
    }

    /** Sakelar global penilaian DPL (bawaan nyala; gagal baca → nyala). */
    public static function dplEnabled(): bool
    {
        return Setting::get('alur.dpl_menilai') !== false;
    }

    public function isMentorOnly(): bool
    {
        return $this->scheme === 'mentor_only' || $this->weightLecturer === 0;
    }

    public function isLecturerOnly(): bool
    {
        return $this->weightMentor === 0 && $this->weightLecturer > 0;
    }
}
