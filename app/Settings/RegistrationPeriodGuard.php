<?php

namespace App\Settings;

use App\Models\SystemSetting;
use App\Models\SystemSettingRevision;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class RegistrationPeriodGuard
{
    /** @return list<string> */
    public static function scopes(array $keys): array
    {
        $scopes = [];
        foreach (['akun', 'pengajuan'] as $scope) {
            foreach ($keys as $key) {
                if (str_starts_with($key, "pendaftaran.{$scope}.")) {
                    $scopes[] = $scope;
                    break;
                }
            }
        }

        return $scopes;
    }

    public static function lock(array $scopes): void
    {
        // Kunci tanggal satu per satu tidak cukup: baris bawaan belum ada di basis data.
        if ($scopes !== [] && DB::connection()->getDriverName() === 'pgsql') {
            foreach ($scopes as $scope) {
                DB::select('select pg_advisory_xact_lock(hashtext(?))', ['pendaftaran.'.$scope]);
            }
        }
    }

    public static function validate(array $scopes): void
    {
        foreach ($scopes as $scope) {
            $prefix = "pendaftaran.{$scope}.";
            $keys = [$prefix.'mode', $prefix.'mulai', $prefix.'selesai'];
            $pending = SystemSettingRevision::pending()->whereIn('key', $keys)
                ->orderBy('effective_at')->orderBy('id')->lockForUpdate()->get();
            $values = SystemSetting::whereIn('key', $keys)->pluck('value', 'key')->all();
            self::validateDates($prefix, $values);

            // Semua revisi dengan waktu berlaku yang sama diterapkan dalam satu transaksi.
            foreach ($pending->groupBy(fn ($revision) => $revision->effective_at->getTimestamp()) as $batch) {
                foreach ($batch as $revision) {
                    $values[$revision->key] = $revision->new_value;
                }
                self::validateDates($prefix, $values);
            }
        }
    }

    private static function validateDates(string $prefix, array $values): void
    {
        $scheduled = ($values[$prefix.'mode'] ?? 'buka') === 'terjadwal';
        $start = $values[$prefix.'mulai'] ?? '';
        $end = $values[$prefix.'selesai'] ?? '';
        $errors = [];
        if ($scheduled && $start === '') {
            $errors['settings.'.$prefix.'mulai'] = 'Isi tanggal mulai untuk periode terjadwal.';
        }
        if ($scheduled && $end === '') {
            $errors['settings.'.$prefix.'selesai'] = 'Isi tanggal selesai untuk periode terjadwal.';
        }
        if ($start !== '' && $end !== '' && $end < $start) {
            $errors['settings.'.$prefix.'selesai'] = 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.';
        }
        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
