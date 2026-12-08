<?php

namespace App\Support;

use Carbon\Exceptions\InvalidFormatException;
use Closure;
use Illuminate\Support\Carbon;

final readonly class InternshipPeriod
{
    public int $minimumMonths;

    public int $maximumMonths;

    public ?string $earliestStart;

    public function __construct()
    {
        $this->minimumMonths = (int) Setting::get('pendaftaran.durasi.min_bulan');
        $this->maximumMonths = (int) Setting::get('pendaftaran.durasi.maks_bulan');
        $this->earliestStart = Setting::get('pendaftaran.durasi.boleh_mulai_lampau') ? null : now('Asia/Jakarta')->toDateString();
    }

    public function rules(mixed $startDate, bool $revision = false): array
    {
        $rules = ['start_date' => ['bail', 'required', 'date'], 'end_date' => ['bail', 'required', 'date']];
        if ($revision) {
            return $rules;
        }

        if ($this->earliestStart !== null) {
            $rules['start_date'][] = 'after_or_equal:'.$this->earliestStart;
        }
        $rules['end_date'][] = function (string $attribute, mixed $value, Closure $fail) use ($startDate) {
            if (! is_string($startDate) || trim($startDate) === '') {
                return;
            }
            try {
                $issue = $this->durationIssue(Carbon::parse($startDate), Carbon::parse((string) $value));
            } catch (InvalidFormatException) {
                return;
            }
            if ($issue !== null) {
                $fail($issue);
            }
        };

        return $rules;
    }

    public function draftIssue(Carbon $start, Carbon $end): ?string
    {
        if ($this->earliestStart !== null && $start->toDateString() < $this->earliestStart) {
            return 'Tanggal mulai magang tidak boleh sebelum hari ini.';
        }

        return $this->durationIssue($start, $end);
    }

    private function durationIssue(Carbon $start, Carbon $end): ?string
    {
        if ($end->lt($start->copy()->addMonthsNoOverflow($this->minimumMonths))) {
            return "Periode magang minimal {$this->minimumMonths} bulan sejak tanggal mulai.";
        }

        // Pertahankan aturan satu tahun lama untuk tanggal mulai 29 Februari.
        $latest = $this->maximumMonths === 12 ? $start->copy()->addYear() : $start->copy()->addMonthsNoOverflow($this->maximumMonths);
        if ($end->gt($latest)) {
            $limit = $this->maximumMonths === 12 ? '1 tahun' : "{$this->maximumMonths} bulan";

            return "Periode magang paling lama {$limit} sejak tanggal mulai.";
        }

        return null;
    }
}
