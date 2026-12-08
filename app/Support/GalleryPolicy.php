<?php

namespace App\Support;

use App\Models\InternshipProject;

/** Satu pintu pembacaan pengaturan Galeri Proyek. */
final class GalleryPolicy
{
    public const MODE_DIRECT = 'langsung';

    public const MODE_APPROVAL = 'disetujui';

    public const MODE_OFF = 'mati';

    public const OFF_MESSAGE = 'Galeri proyek hanya dapat dilihat setelah masuk ke akun.';

    public const INTERACTION_OFF_MESSAGE = 'Suka dan komentar pada proyek sedang dimatikan.';

    public const APPROVAL_MESSAGE = 'Proyek tampil di galeri publik setelah disetujui Admin Dinas atau Super Admin.';

    /** Kategori yang ditawarkan pada formulir sebelum pengaturan ini ada (tanpa alias lama "desain"). */
    private const DEFAULT_KEYS = ['teknologi', 'buku', 'media', 'preservasi', 'tata_kelola', 'lainnya'];

    public static function mode(): string
    {
        $mode = (string) Setting::get('galeri.mode');

        return in_array($mode, [self::MODE_DIRECT, self::MODE_APPROVAL, self::MODE_OFF], true) ? $mode : self::MODE_DIRECT;
    }

    public static function publicEnabled(): bool
    {
        return self::mode() !== self::MODE_OFF;
    }

    public static function requiresApproval(): bool
    {
        return self::mode() === self::MODE_APPROVAL;
    }

    public static function perYear(): int
    {
        return max(1, (int) Setting::get('galeri.per_tahun'));
    }

    public static function interactionsEnabled(): bool
    {
        return (bool) Setting::get('galeri.interaksi');
    }

    /**
     * Kategori aktif, urut sesuai pengaturan, berikut warna lencananya.
     *
     * @return array<string, array{label: string, badge: string, bg: string, text: string, border: string}>
     */
    public static function categories(): array
    {
        $categories = [];
        foreach (self::parseLines((string) Setting::get('galeri.kategori')) as $key => $label) {
            $style = InternshipProject::CATEGORIES[$key] ?? InternshipProject::CATEGORIES['lainnya'];
            $categories[$key] = ['label' => $label] + $style;
        }

        return $categories !== [] ? $categories : self::defaultCategories();
    }

    public static function defaultCategoryLines(): string
    {
        return implode("\n", array_map(
            fn (string $key): string => $key.'|'.InternshipProject::CATEGORIES[$key]['label'],
            self::DEFAULT_KEYS,
        ));
    }

    public static function validateCategoryLines(string $value): ?string
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: []), fn (string $line): bool => $line !== ''));
        if ($lines === [] || count($lines) > 15) {
            return 'Isi 1 sampai 15 kategori.';
        }

        $seen = [];
        foreach ($lines as $line) {
            if (! preg_match('/^([a-z][a-z0-9_]{1,29})\|([^|]{2,60})$/u', $line, $match) || trim($match[2]) === '') {
                return 'Periksa baris "'.$line.'". Gunakan format kode|Nama kategori; kode memakai huruf kecil, angka, atau garis bawah.';
            }
            if (isset($seen[$match[1]])) {
                return 'Kode kategori "'.$match[1].'" dipakai lebih dari sekali.';
            }
            $seen[$match[1]] = true;
        }

        return isset($seen['lainnya']) ? null : 'Kategori dengan kode lainnya wajib ada.';
    }

    /** @return array<string, string> */
    private static function parseLines(string $value): array
    {
        if (self::validateCategoryLines($value) !== null) {
            return [];
        }

        $parsed = [];
        foreach (preg_split('/\R/', $value) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            [$key, $label] = explode('|', $line, 2);
            $parsed[$key] = trim($label);
        }

        return $parsed;
    }

    /** @return array<string, array{label: string, badge: string, bg: string, text: string, border: string}> */
    private static function defaultCategories(): array
    {
        return array_intersect_key(InternshipProject::CATEGORIES, array_flip(self::DEFAULT_KEYS));
    }
}
