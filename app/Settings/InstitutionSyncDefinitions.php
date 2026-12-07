<?php

namespace App\Settings;

final class InstitutionSyncDefinitions
{
    /** @return list<SettingDefinition> */
    public static function all(): array
    {
        $definitions = [];
        foreach (['sekolah' => 'school', 'kampus' => 'college'] as $section => $kind) {
            $prefix = 'institusi.'.$section.'.';
            $config = 'services.'.$kind.'_directory.';
            $definitions[] = new SettingDefinition(
                $prefix.'aktif', 'data-institusi', $section, 'Aktifkan sinkronisasi '.$section,
                'Berlaku untuk sinkronisasi manual dan terjadwal. Pencarian peserta tetap memakai data lokal.',
                'bool', (bool) config($config.'enabled', true), ['required', 'boolean'], usedIn: 'Klien direktori dan penjadwal',
            );
            $definitions[] = new SettingDefinition(
                $prefix.'interval_hari', 'data-institusi', $section, 'Jarak sinkronisasi '.$section.' (hari)',
                'Dihitung sejak sinkronisasi penuh terakhir yang berhasil. Penjadwal memeriksanya setiap jam.',
                'int', 7, ['required', 'integer', 'between:1,365'], usedIn: 'Penjadwal sinkronisasi',
            );
            $definitions[] = new SettingDefinition(
                $prefix.'timeout', 'data-institusi', $section, 'Batas waktu permintaan '.$section.' (detik)',
                $kind === 'school' ? 'Batas waktu untuk setiap permintaan halaman direktori.' : 'Batas waktu untuk uji koneksi direktori.',
                'int', (int) config($config.'timeout', $kind === 'school' ? 15 : 5), ['required', 'integer', 'between:1,35'], usedIn: 'Klien direktori',
            );
        }

        $definitions[] = new SettingDefinition(
            'institusi.kampus.timeout_sinkron', 'data-institusi', 'kampus', 'Batas waktu unduh seluruh kampus (detik)',
            'Berlaku saat sinkronisasi mengambil seluruh direktori kampus dalam satu permintaan.',
            'int', (int) config('services.college_directory.bulk_timeout', 30), ['required', 'integer', 'between:5,35'], usedIn: 'Sinkronisasi kampus',
        );

        return $definitions;
    }
}
