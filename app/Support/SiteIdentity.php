<?php

namespace App\Support;

final class SiteIdentity
{
    public const NAME = 'identitas.aplikasi.nama';

    public const COLOR = 'identitas.aplikasi.warna';

    public const CONTACT = [
        'alamat' => 'Jl. Tunjungan No. 1-3 (Gedung Siola) Lantai 4, Surabaya',
        'telepon' => '(031) 8707329',
        'email' => '',
        'situs' => '',
    ];

    public const PALETTES = ['bawaan' => 'Biru bawaan', 'hijau' => 'Hijau', 'ungu' => 'Ungu'];

    public static function name(string $fallback): string
    {
        $name = (string) Setting::get(self::NAME);

        return $name !== '' ? $name : $fallback;
    }

    public static function contact(string $field): string
    {
        return (string) Setting::get('identitas.kontak.'.$field);
    }

    /** @return array<int, string> */
    public static function colors(): array
    {
        return match (Setting::get(self::COLOR)) {
            'hijau' => [50 => '#ecfdf5', 100 => '#d1fae5', 200 => '#a7f3d0', 300 => '#6ee7b7',
                400 => '#34d399', 500 => '#059669', 600 => '#047857', 700 => '#065f46',
                800 => '#064e3b', 900 => '#022c22', 950 => '#022019'],
            'ungu' => [50 => '#f5f3ff', 100 => '#ede9fe', 200 => '#ddd6fe', 300 => '#c4b5fd',
                400 => '#a78bfa', 500 => '#7c3aed', 600 => '#6d28d9', 700 => '#5b21b6',
                800 => '#4c1d95', 900 => '#2e1065', 950 => '#21103e'],
            default => [],
        };
    }
}
