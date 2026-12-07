<?php

namespace App\Support;

use App\Models\Placement;
use App\Models\StudentProfile;
use App\Services\PrivateDocumentStorage;
use Illuminate\Support\Facades\Storage;

/**
 * Isi tambahan transkrip sertifikat yang bisa dinyalakan di Pengaturan Sistem (B15):
 * foto peserta dan judul proyek. Bawaan keduanya mati agar sertifikat lama tidak berubah.
 */
final class CertificateExtras
{
    private const PHOTO_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    private const MAX_PHOTO_BYTES = 4 * 1024 * 1024;

    /**
     * Foto profil sebagai data URI, karena foto disimpan di disk privat dan sertifikat juga
     * dibuka lewat tautan cek keaslian tanpa sesi masuk.
     */
    public static function photoDataUri(?StudentProfile $profile): ?string
    {
        $path = $profile?->getRawOriginal('photo');
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $location = PrivateDocumentStorage::locate($path);
        if ($location === null) {
            return null;
        }

        $disk = Storage::disk($location['disk']);
        if (! $disk->exists($location['path']) || $disk->size($location['path']) > self::MAX_PHOTO_BYTES) {
            return null;
        }

        $contents = $disk->get($location['path']);
        $mime = $contents !== null ? (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents) : false;
        if (! is_string($mime) || ! in_array($mime, self::PHOTO_MIMES, true)) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }

    /**
     * Judul proyek inovasi peserta (milik sendiri atau sebagai anggota kelompok), terlama dulu.
     *
     * @return list<string>
     */
    public static function projectTitles(?Placement $placement, int $limit = 3): array
    {
        if ($placement === null) {
            return [];
        }

        return $placement->allProjects()
            ->sortBy('created_at')
            ->pluck('title')
            ->map(fn ($title): string => trim((string) $title))
            ->filter()
            ->unique()
            ->take($limit)
            ->values()
            ->all();
    }
}
