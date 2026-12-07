<?php

namespace App\Support;

use App\Models\PortalAsset;
use App\Models\User;
use Illuminate\Container\Attributes\Scoped;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

#[Scoped]
class PortalAssets
{
    public const IMAGES = [
        'logo-pemkot' => 'Logo pemerintah',
        'logo-instansi' => 'Logo instansi',
        'favicon' => 'Favicon',
    ];

    public const GUIDES = [
        'panduan-peserta' => 'Peserta magang',
        'panduan-mentor' => 'Mentor lapangan',
        'panduan-pembimbing' => 'Pembimbing kampus atau sekolah',
        'panduan-admin-kampus' => 'Admin kampus atau sekolah',
        'panduan-admin-dinas' => 'Admin dinas',
        'panduan-atasan' => 'Atasan',
        'panduan-super-admin' => 'Super Admin',
    ];

    private ?Collection $assets = null;

    public static function maxKb(string $slot): int
    {
        return match (true) {
            $slot === 'favicon' => 1024,
            isset(self::IMAGES[$slot]) => 2048,
            default => 10240,
        };
    }

    public static function imageUrl(string $slot): ?string
    {
        if (! isset(self::IMAGES[$slot])) {
            return null;
        }

        $file = app(self::class)->file($slot);

        return $file ? route('portal-assets.image', [$slot, basename($file)], false) : null;
    }

    public static function guideSlot(User $user): ?string
    {
        if ($user->isSuperAdmin()) {
            return 'panduan-super-admin';
        }

        return match ($user->role) {
            'mahasiswa' => 'panduan-peserta',
            'mentor', 'pembimbing' => 'panduan-mentor',
            'dosen', 'academic_advisor' => 'panduan-pembimbing',
            'universitas' => 'panduan-admin-kampus',
            'admin' => 'panduan-admin-dinas',
            'supervisor' => 'panduan-atasan',
            default => null,
        };
    }

    public function file(string $slot): ?string
    {
        $this->assets ??= $this->load();
        $path = $this->assets->get($slot)?->file_path;

        return is_string($path) && Storage::disk('local')->exists($path) ? $path : null;
    }

    public function flush(): void
    {
        $this->assets = null;
    }

    private function load(): Collection
    {
        try {
            if (Schema::hasTable('portal_assets')) {
                return PortalAsset::query()->whereNotNull('file_path')->get()->keyBy('slot');
            }
        } catch (QueryException $exception) {
            report($exception);
        }

        return new Collection;
    }
}
