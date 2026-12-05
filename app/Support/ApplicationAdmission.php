<?php

namespace App\Support;

final class ApplicationAdmission
{
    public static function allowsTrack(bool $school): bool
    {
        return (bool) Setting::get($school ? 'pendaftaran.jalur.siswa' : 'pendaftaran.jalur.mahasiswa');
    }

    public static function maxGroupMembers(): int
    {
        return (int) Setting::get('pendaftaran.kelompok.maks_anggota');
    }
}
