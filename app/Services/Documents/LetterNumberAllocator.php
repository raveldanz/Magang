<?php

namespace App\Services\Documents;

use App\Support\Setting;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Nomor surat penerimaan otomatis berurutan per tahun (kunci 'surat_penerimaan').
 * Mode 'manual' (bawaan) tidak menyentuh penghitung: perilaku nomor cadangan lama tetap dipakai.
 */
class LetterNumberAllocator
{
    public const COUNTER_KEY = 'surat_penerimaan';

    public const DEFAULT_PATTERN = '500.12.2/{NUMBER}/436.7.14/{YEAR}';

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
