<?php

namespace App\Support;

use App\Models\Application;
use App\Models\Placement;
use Carbon\CarbonImmutable;

final class LogbookCompletionPolicy
{
    public const MODE = 'laporan.kelulusan.mode_logbook';

    public const DAYS = 'laporan.kelulusan.hari_logbook';

    public const PERCENT = 'laporan.kelulusan.persen_logbook';

    public const SATURDAY = 'laporan.kalender.sabtu';

    public const SUNDAY = 'laporan.kalender.minggu';

    public const HOLIDAYS = 'laporan.kalender.libur';

    /** @return array<string, string>|null */
    public static function parseHolidays(string $value): ?array
    {
        $holidays = [];
        foreach (preg_split('/\R/u', $value) ?: [] as $line) {
            if (trim($line) === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line, 2));
            $date = $parts[0];
            if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $partsDate)
                || ! checkdate((int) $partsDate[2], (int) $partsDate[3], (int) $partsDate[1])
                || isset($holidays[$date]) || ! isset($parts[1])
                || $parts[1] === '' || mb_strlen($parts[1]) > 100) {
                return null;
            }

            $holidays[$date] = $parts[1];
        }

        return $holidays;
    }

    public static function blocker(Application $application, ?Placement $placement, bool $legacy = false): ?string
    {
        $mode = $legacy ? 'entry' : Setting::get(self::MODE);
        if ($mode === 'entry' || $placement === null || ! $application->start_date || ! $application->end_date) {
            return $placement?->has_filled_logbook ? null : 'Logbook aktivitas magang belum pernah diisi.';
        }

        $start = CarbonImmutable::parse($application->start_date, 'Asia/Jakarta')->startOfDay();
        $end = CarbonImmutable::parse($application->end_date, 'Asia/Jakarta')->startOfDay();
        $from = $start->toDateString();
        $to = $end->toDateString();
        $dates = $placement->relationLoaded('logbooks')
            ? $placement->logbooks->pluck('date')
            : $placement->logbooks()->whereBetween('date', [$from, $to])->distinct()->pluck('date');
        $days = $dates->map(fn ($date) => substr((string) $date, 0, 10))
            ->filter(fn (string $date) => $date >= $from && $date <= $to)->unique();

        if ($mode === 'days') {
            $minimum = (int) Setting::get(self::DAYS);

            return $days->count() >= $minimum ? null : sprintf('Logbook baru terisi %d dari minimal %d hari.', $days->count(), $minimum);
        }

        $workDays = self::workDays($start, $end);
        if ($workDays === []) {
            return $days->isNotEmpty() ? null : 'Isi satu entri logbook karena periode ini tidak memiliki hari kerja.';
        }

        $percent = (int) Setting::get(self::PERCENT);
        $minimum = intdiv(count($workDays) * $percent + 99, 100);
        $present = $days->filter(fn (string $day) => isset($workDays[$day]))->count();

        return $present >= $minimum ? null : sprintf('Logbook baru terisi %d dari minimal %d hari kerja (%d%%).', $present, $minimum, $percent);
    }

    /** @return array<string, true> */
    private static function workDays(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $holidays = self::parseHolidays((string) Setting::get(self::HOLIDAYS)) ?? [];
        $weekdays = [1, 2, 3, 4, 5];
        if (Setting::get(self::SATURDAY)) {
            $weekdays[] = 6;
        }
        if (Setting::get(self::SUNDAY)) {
            $weekdays[] = 7;
        }

        $days = [];
        for ($date = $start; $date <= $end; $date = $date->addDay()) {
            $key = $date->toDateString();
            if (in_array($date->dayOfWeekIso, $weekdays, true) && ! isset($holidays[$key])) {
                $days[$key] = true;
            }
        }

        return $days;
    }

    /** Correlated readiness check for the admin queue, avoiding a database lookup per application. */
    public static function eligibilitySql(string $driver, array &$bindings): string
    {
        $mode = Setting::get(self::MODE);
        $fromPlacement = 'FROM placements p JOIN logbooks lb ON lb.placement_id = p.id WHERE p.application_id = applications.id';
        $any = "EXISTS (SELECT 1 {$fromPlacement})";
        if ($mode === 'entry') {
            return $any;
        }

        $inPeriod = "{$fromPlacement} AND lb.date BETWEEN applications.start_date AND applications.end_date";
        if ($mode === 'days') {
            $bindings[] = (int) Setting::get(self::DAYS);
            $dated = "(SELECT COUNT(DISTINCT lb.date) {$inPeriod}) >= ?";
        } else {
            $start = $driver === 'pgsql' ? 'CAST(applications.start_date AS date)' : 'DATE(applications.start_date)';
            $next = $driver === 'pgsql' ? 'day + 1' : "DATE(day, '+1 day')";
            $weekday = $driver === 'pgsql' ? 'CAST(EXTRACT(ISODOW FROM day) AS integer)' : "(CAST(STRFTIME('%w', day) AS integer) + 6) % 7 + 1";
            $workingDays = [1, 2, 3, 4, 5];
            if (Setting::get(self::SATURDAY)) {
                $workingDays[] = 6;
            }
            if (Setting::get(self::SUNDAY)) {
                $workingDays[] = 7;
            }

            $dates = array_keys(self::parseHolidays((string) Setting::get(self::HOLIDAYS)) ?? []);
            $weekdaySlots = implode(', ', array_fill(0, count($workingDays), '?'));
            $holidaySlots = implode(', ', array_fill(0, count($dates), '?'));
            $exclude = $dates === [] ? '' : " AND day NOT IN ({$holidaySlots})";
            array_push($bindings, ...$workingDays, ...$dates);
            $bindings[] = (int) Setting::get(self::PERCENT);
            $dated = "(WITH RECURSIVE calendar(day) AS (
                SELECT {$start} WHERE applications.start_date <= applications.end_date
                UNION ALL
                SELECT {$next} FROM calendar WHERE day < applications.end_date
            ), workdays AS (SELECT day FROM calendar WHERE ({$weekday}) IN ({$weekdaySlots}){$exclude})
            SELECT CASE WHEN COUNT(*) = 0 THEN EXISTS (SELECT 1 {$inPeriod})
                ELSE (SELECT COUNT(DISTINCT lb.date) {$inPeriod} AND lb.date IN (SELECT day FROM workdays)) * 100 >= COUNT(*) * ?
                END FROM workdays)";
        }

        return "(CASE WHEN applications.start_date IS NULL OR applications.end_date IS NULL THEN {$any} ELSE {$dated} END)";
    }
}
