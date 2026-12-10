<?php

namespace App\Services\Security;

use App\Support\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Cadangan database (Keamanan I9). Berkas disimpan di storage/app/backups (tidak bisa dibuka dari
 * web) dan dibuat lewat perintah lama `db:export-sql`. Cadangan terjadwal bawaannya mati.
 */
class DatabaseBackups
{
    public const AUTO_PREFIX = 'cadangan_otomatis_';

    public const MANUAL_PREFIX = 'cadangan_manual_';

    private const NAME_PATTERN = '/^[A-Za-z0-9_.-]+\.sql$/';

    public function directory(): string
    {
        return storage_path('app/backups');
    }

    public function enabled(): bool
    {
        return (bool) Setting::get('keamanan.cadangan.aktif');
    }

    /**
     * @return list<array{name: string, size: int, created_at: Carbon, automatic: bool}>
     */
    public function all(): array
    {
        if (! File::isDirectory($this->directory())) {
            return [];
        }

        $files = [];
        foreach (File::files($this->directory()) as $file) {
            $name = $file->getFilename();
            if (! preg_match(self::NAME_PATTERN, $name)) {
                continue;
            }
            $files[] = [
                'name' => $name,
                'size' => (int) $file->getSize(),
                'created_at' => Carbon::createFromTimestamp($file->getMTime()),
                'automatic' => str_starts_with($name, self::AUTO_PREFIX),
            ];
        }

        usort($files, fn (array $a, array $b): int => $b['created_at'] <=> $a['created_at'] ?: strcmp($b['name'], $a['name']));

        return $files;
    }

    /** Jalur berkas cadangan yang sah, atau null bila nama tidak sah/berkas tidak ada. */
    public function path(string $name): ?string
    {
        if (! preg_match(self::NAME_PATTERN, $name) || str_contains($name, '..')) {
            return null;
        }

        $path = $this->directory().DIRECTORY_SEPARATOR.$name;

        return File::isFile($path) ? $path : null;
    }

    public function due(?Carbon $now = null): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        $latest = collect($this->all())->firstWhere('automatic', true);
        $days = max(1, (int) Setting::get('keamanan.cadangan.jarak_hari'));

        // Toleransi 30 menit agar pemeriksaan tiap jam tidak bergeser satu jam setiap hari.
        return $latest === null
            || $latest['created_at']->lte(($now ?? now())->copy()->subDays($days)->addMinutes(30));
    }

    /** Buat cadangan baru dan kembalikan nama berkasnya. */
    public function create(bool $automatic): string
    {
        $name = ($automatic ? self::AUTO_PREFIX : self::MANUAL_PREFIX).now()->format('Ymd_His').'.sql';

        $status = Artisan::call('db:export-sql', ['--filename' => $name]);

        $path = $this->path($name);
        if ($status !== 0 || $path === null || File::size($path) === 0) {
            throw new RuntimeException('Cadangan database gagal dibuat. Periksa log aplikasi.');
        }

        return $name;
    }

    /** Hapus cadangan otomatis tertua di luar jumlah yang disimpan. */
    public function prune(): int
    {
        $keep = max(1, (int) Setting::get('keamanan.cadangan.simpan'));
        $old = array_slice(array_values(array_filter($this->all(), fn (array $file): bool => $file['automatic'])), $keep);

        foreach ($old as $file) {
            File::delete($this->directory().DIRECTORY_SEPARATOR.$file['name']);
        }

        return count($old);
    }
}
