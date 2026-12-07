<?php

namespace App\Settings;

final class CommunicationReminderDefinitions
{
    public static function all(): array
    {
        $items = [
            'lewat_hari' => ['Jarak pengingat magang berakhir (hari)', 'Mulai sehari setelah magang berakhir, ulangi selama syarat kelulusan belum lengkap.', 7],
            'logbook_hari' => ['Jarak pengingat logbook kosong (hari)', 'Hitung sejak tanggal mulai. Kirim kepada peserta yang belum pernah mengisi logbook selama masa magang.', 0],
            'penilaian_hari' => ['Pengingat penilaian sebelum magang berakhir (hari)', 'Kirim sekali kepada Mentor Lapangan atau Pembimbing Kampus/Sekolah yang nilainya belum lengkap, sejumlah hari sebelum tanggal selesai.', 0],
        ];
        $definitions = [];
        foreach ($items as $key => [$label, $help, $default]) {
            $definitions[] = new SettingDefinition(
                key: 'komunikasi.pengingat.'.$key, category: 'komunikasi', section: 'pengingat',
                label: $label, help: $help.' Isi 0 untuk menonaktifkan.', type: 'int', default: $default,
                rules: ['required', 'integer', 'between:0,365'], usedIn: 'Sinkronisasi harian status magang',
            );
        }

        return $definitions;
    }
}
