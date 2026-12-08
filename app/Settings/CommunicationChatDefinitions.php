<?php

namespace App\Settings;

final class CommunicationChatDefinitions
{
    public const ATTACHMENT_TYPES = ['image' => 'gambar', 'video' => 'video', 'audio' => 'audio', 'document' => 'dokumen'];

    public const CONTACT_ROLES = [
        'helpdesk' => ['super_admin'],
        'dinas' => ['admin', 'supervisor'],
        'kampus' => ['universitas', 'university'],
        'mentor' => ['mentor', 'pembimbing'],
        'dosen' => ['dosen', 'academic_advisor'],
    ];

    public static function all(): array
    {
        $fields = [];
        foreach ([
            'max_upload_kb' => ['Ukuran maksimal satu lampiran (KB)', 10240, 1],
            'max_files_per_message' => ['Jumlah lampiran per pesan', 5, 1],
            'group_max_members' => ['Jumlah anggota maksimal per grup chat', 100, 2],
        ] as $key => [$label, $default, $min]) {
            $fields[] = new SettingDefinition('komunikasi.chat.'.$key, 'komunikasi', 'chat', $label, 'Berlaku saat menambahkan lampiran atau anggota baru.', 'int', (int) config('chat.'.$key, $default), ['required', 'integer', 'min:'.$min, 'max:2147483647'], usedIn: 'Chat');
        }
        $switches = ['voice' => 'Izinkan rekaman pesan suara'];
        foreach (self::ATTACHMENT_TYPES as $key => $label) {
            $switches['lampiran_'.$key] = 'Izinkan lampiran '.$label;
        }
        foreach (array_keys(self::CONTACT_ROLES) as $key) {
            $switches['kontak_'.$key] = 'Peserta boleh memulai chat dengan '.(['dinas' => 'admin dinas dan supervisor', 'kampus' => 'admin kampus atau sekolah', 'dosen' => 'pembimbing kampus atau sekolah'][$key] ?? $key);
        }
        foreach ($switches as $key => $label) {
            $help = str_starts_with($key, 'kontak_') ? 'Hanya kontak yang memiliki hubungan sesuai aturan direktori chat.' : 'Berlaku untuk pesan baru.';
            $fields[] = new SettingDefinition('komunikasi.chat.'.$key, 'komunikasi', 'chat', $label, $help, 'bool', true, ['required', 'boolean'], usedIn: 'Chat');
        }

        return $fields;
    }
}
