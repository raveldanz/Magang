<?php

namespace App\Settings;

final class CommunicationDeliveryDefinitions
{
    public static function all(): array
    {
        $items = [];
        foreach (['reset_password' => 'Email pemulihan kata sandi', 'verifikasi' => 'Email verifikasi alamat'] as $key => $label) {
            $items[] = new SettingDefinition('komunikasi.email.'.$key, 'komunikasi', 'email', $label, 'Izinkan pengiriman saat pengguna meminta tautan.', 'bool', true, ['required', 'boolean'], usedIn: 'Layanan akun');
        }
        foreach (['salam' => 'Salam pembuka', 'penutup' => 'Salam penutup', 'tanda_tangan' => 'Tanda tangan'] as $key => $label) {
            $items[] = new SettingDefinition('komunikasi.email.'.$key, 'komunikasi', 'email', $label.' email', 'Kosongkan untuk memakai teks bawaan.', 'text', '', ['nullable', 'string', 'max:250'], usedIn: 'Email notifikasi');
        }
        $items[] = new SettingDefinition('komunikasi.push.aktif', 'komunikasi', 'push', 'Izinkan notifikasi browser', 'Penerima tetap menentukan izin notifikasi di perangkatnya.', 'bool', true, ['required', 'boolean'], usedIn: 'Push dan notifikasi desktop chat');

        return $items;
    }
}
