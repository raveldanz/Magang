<?php

namespace App\Services\Documents;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\InternshipGroup;
use App\Support\Setting;
use Brick\Math\BigInteger;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Penomoran surat penerimaan. Penghitung tahunan hanya dipakai dalam mode otomatis.
 */
class LetterNumberAllocator
{
    public const COUNTER_KEY = 'surat_penerimaan';

    public const DEFAULT_PATTERN = '500.12.2/{NUMBER}/436.7.14/{YEAR}';

    public const DISPUSIP_CLASSIFICATION = '400.14.5.4';

    public const DISPUSIP_AGENCY_CODE = '436.7.17';

    public function usesDispusipFormat(?int $agencyId): bool
    {
        return $agencyId !== null && $agencyId === $this->dispusipIssuerId();
    }

    public function dispusipIssuerId(): ?int
    {
        return in_array(Setting::get('dokumen.nomor_surat.mode'), ['manual_dispusip', 'otomatis_dispusip'], true)
            && Schema::hasTable('document_counters')
            ? AgencyProfile::certificateIssuerId()
            : null;
    }

    public function preparedDispusipLetter(Application|InternshipGroup $target): ?Application
    {
        if ($target instanceof Application && $target->letter_number && in_array($target->statusValue(), ['accepted', 'active', 'completed'], true)) {
            return $target;
        }

        $members = $target instanceof Application
            ? ($target->group?->applications ?? collect([$target]))
            : $target->applications;

        $issued = $members->first(fn (Application $app) => $app->letter_number
            && in_array($app->statusValue(), ['accepted', 'active', 'completed'], true));

        return $issued ?? $members->first(fn (Application $app) => $app->statusValue() === 'waiting_approval'
            && $app->letter_date
            && preg_match('/^400\.14\.5\.4\/[0-9]{1,20}\/436\.7\.17\/([0-9]{4})$/D', (string) $app->letter_number, $matches)
            && $matches[1] === substr((string) $app->letter_date, 0, 4));
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    public function dispusipDetails(
        Application|InternshipGroup $target,
        ?string $sequence,
        ?string $date,
        bool $issuing,
    ): array {
        if ($issued = $this->preparedDispusipLetter($target)) {
            return [$issued->letter_number, $issued->letter_date];
        }
        $automatic = $this->dispusipAutomatic();
        if (! $issuing && ! $automatic && $sequence === null) {
            return [null, null];
        }
        if (! $automatic && $sequence === null) {
            throw ValidationException::withMessages(['letter_sequence' => 'Isi urutan nomor surat sebelum menerbitkan surat Dispusip.']);
        }

        $issuedOn = $date ? Carbon::parse($date) : now();
        $sequence = $this->reserveDispusipSequence($issuedOn->year, $automatic ? null : $sequence);

        return [
            self::DISPUSIP_CLASSIFICATION.'/'.$sequence.'/'.self::DISPUSIP_AGENCY_CODE.'/'.$issuedOn->year,
            $issuedOn->toDateString(),
        ];
    }

    public function dispusipAutomatic(): bool
    {
        return Setting::get('dokumen.nomor_surat.mode') === 'otomatis_dispusip';
    }

    /** Dipanggil di transaksi ACC agar reservasi nomor dan penyimpanan surat berhasil bersama. */
    private function reserveDispusipSequence(int $year, ?string $manual): string
    {
        $key = ['key' => 'register_dispusip', 'year' => $year];
        DB::table('document_counters')->insertOrIgnore($key + ['last_number' => 0, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('document_counters')->where($key)->lockForUpdate()->first();

        $prefix = self::DISPUSIP_CLASSIFICATION.'/';
        $suffix = '/'.self::DISPUSIP_AGENCY_CODE.'/'.$year;
        $max = BigInteger::zero();
        $width = 3;
        $requested = $manual === null ? null : BigInteger::of($manual);
        foreach (['applications', 'internship_groups'] as $table) {
            $numbers = DB::table($table)->where('letter_number', 'like', $prefix.'%'.$suffix)
                ->distinct()->pluck('letter_number');
            foreach ($numbers as $number) {
                $digits = substr($number, strlen($prefix), -strlen($suffix));
                if (! ctype_digit($digits)) {
                    continue;
                }
                $used = BigInteger::of($digits);
                if ($requested?->isEqualTo($used)) {
                    throw ValidationException::withMessages(['letter_sequence' => 'Urutan ini sudah dipakai pada tahun tersebut.']);
                }
                if ($used->isGreaterThanOrEqualTo($max)) {
                    $width = $used->isEqualTo($max) ? max($width, strlen($digits)) : max(3, strlen($digits));
                    $max = $used;
                }
            }
        }

        return $manual ?? str_pad((string) $max->plus(1), $width, '0', STR_PAD_LEFT);
    }

    public function isAutomatic(): bool
    {
        return Setting::get('dokumen.nomor_surat.mode') === 'otomatis';
    }

    /**
     * Nomor untuk surat yang belum bernomor: urutan berikutnya bila mode otomatis,
     * selain itu nomor cadangan lama ($legacy) tanpa menyentuh penghitung.
     */
    public function resolve(string $legacy, ?CarbonInterface $date = null): string
    {
        return $this->isAutomatic() ? $this->next($date ?? now()) : $legacy;
    }

    public function next(CarbonInterface $date): string
    {
        $year = (int) $date->format('Y');

        $number = DB::transaction(function () use ($year) {
            $where = ['key' => self::COUNTER_KEY, 'year' => $year];

            // insertOrIgnore menjaga baris tahun baru tanpa membatalkan transaksi bila dua proses berebut.
            DB::table('document_counters')->insertOrIgnore($where + ['last_number' => 0, 'created_at' => now(), 'updated_at' => now()]);

            $counter = DB::table('document_counters')->where($where)->lockForUpdate()->first();
            $next = (int) $counter->last_number + 1;

            DB::table('document_counters')->where($where)->update(['last_number' => $next, 'updated_at' => now()]);

            return $next;
        });

        return strtr($this->pattern(), [
            '{NUMBER}' => str_pad((string) $number, 3, '0', STR_PAD_LEFT),
            '{YEAR}' => (string) $year,
        ]);
    }

    private function pattern(): string
    {
        $pattern = Setting::get('dokumen.nomor_surat.pola');

        return is_string($pattern) && str_contains($pattern, '{NUMBER}') ? $pattern : self::DEFAULT_PATTERN;
    }
}
