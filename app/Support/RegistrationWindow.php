<?php

namespace App\Support;

final class RegistrationWindow
{
    public static function isOpen(string $scope): bool
    {
        $prefix = 'pendaftaran.'.$scope.'.';
        $mode = Setting::get($prefix.'mode');
        if ($mode !== 'terjadwal') {
            return $mode !== 'tutup';
        }

        $start = Setting::get($prefix.'mulai');
        $end = Setting::get($prefix.'selesai');
        $today = now('Asia/Jakarta')->toDateString();

        return is_string($start) && $start !== '' && is_string($end) && $start <= $today && $today <= $end;
    }
}
