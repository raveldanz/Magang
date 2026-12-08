<?php

namespace App\Settings;

use App\Support\GalleryPolicy;
use Illuminate\Validation\Rule;

/** Butir kategori Galeri Proyek (J1-J5). Bawaan = perilaku galeri sebelum pengaturan ini ada. */
final class GalleryDefinitions
{
    /** @return list<SettingDefinition> */
    public static function all(): array
    {
        $modes = [
            GalleryPolicy::MODE_DIRECT => 'Langsung tampil di galeri publik',
            GalleryPolicy::MODE_APPROVAL => 'Tampil setelah disetujui admin',
            GalleryPolicy::MODE_OFF => 'Galeri publik dimatikan',
        ];

        return [
            new SettingDefinition(
                key: 'galeri.mode', category: 'galeri-proyek', section: 'tampil',
                label: 'Mode galeri proyek',
                help: 'Langsung: proyek publik peserta langsung tampil. Setelah disetujui: proyek baru disimpan privat sampai Admin Dinas atau Super Admin menampilkannya. Dimatikan: pengunjung yang belum masuk tidak bisa membuka galeri; pengguna yang sudah masuk tetap bisa.',
                type: 'select', default: GalleryPolicy::MODE_DIRECT, rules: ['required', 'string', Rule::in(array_keys($modes))],
                options: $modes, usedIn: 'Galeri Proyek Dinas dan formulir proyek peserta',
                keywords: ['galeri', 'proyek', 'publik', 'moderasi', 'persetujuan'], risky: true,
            ),
            new SettingDefinition(
                key: 'galeri.per_tahun', category: 'galeri-proyek', section: 'tampil',
                label: 'Jumlah proyek per tahun di galeri',
                help: 'Banyaknya proyek yang ditampilkan untuk setiap tahun sebelum muncul halaman berikutnya.',
                type: 'int', default: 3, rules: ['required', 'integer', 'between:1,24'],
                usedIn: 'Galeri Proyek Dinas', keywords: ['galeri', 'per tahun', 'halaman'],
            ),
            new SettingDefinition(
                key: 'galeri.interaksi', category: 'galeri-proyek', section: 'tampil',
                label: 'Izinkan suka dan komentar',
                help: 'Bila dimatikan, tombol suka dan kolom komentar disembunyikan dan permintaan baru ditolak. Komentar lama tidak dihapus.',
                type: 'bool', default: true, rules: ['required', 'boolean'],
                usedIn: 'Halaman detail proyek', keywords: ['suka', 'like', 'komentar'],
            ),
            new SettingDefinition(
                key: 'galeri.kategori', category: 'galeri-proyek', section: 'kategori',
                label: 'Daftar kategori proyek',
                help: 'Satu kategori per baris dengan format kode|Nama kategori. Pertahankan kode untuk mengganti nama. Kode lainnya wajib ada untuk proyek di luar daftar.',
                type: 'textarea', default: GalleryPolicy::defaultCategoryLines(),
                rules: ['required', 'string', 'max:2000', function (string $attribute, mixed $value, \Closure $fail): void {
                    $error = GalleryPolicy::validateCategoryLines((string) $value);
                    if ($error !== null) {
                        $fail($error);
                    }
                }],
                usedIn: 'Formulir proyek peserta dan saringan galeri', keywords: ['kategori', 'bidang', 'galeri'],
            ),
        ];
    }
}
