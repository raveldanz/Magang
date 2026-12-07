<?php

namespace App\Services\Settings;

use App\Models\AuditLog;
use App\Models\PortalAsset;
use App\Models\User;
use App\Support\PortalAssets;
use App\Support\SafeUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PortalAssetStore
{
    public function __construct(private readonly PortalAssets $assets) {}

    public function replace(User $admin, string $slot, UploadedFile $file): void
    {
        $allowed = match (true) {
            $slot === 'favicon' => ['png'],
            isset(PortalAssets::IMAGES[$slot]) => ['png', 'jpg', 'webp'],
            default => ['pdf'],
        };
        $extension = SafeUpload::extension($file, $allowed);
        if ($extension === 'bin') {
            throw ValidationException::withMessages(['file' => 'Format berkas tidak dikenali.']);
        }

        $newPath = $file->storeAs('portal-assets/'.$slot, Str::uuid().'.'.$extension, 'local');
        if (! $newPath) {
            throw ValidationException::withMessages(['file' => 'Berkas gagal disimpan. Silakan coba kembali.']);
        }

        try {
            $this->persist($admin, $slot, $newPath);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($newPath);

            throw $exception;
        }
    }

    public function remove(User $admin, string $slot): void
    {
        $this->persist($admin, $slot, null);
    }

    private function persist(User $admin, string $slot, ?string $path): void
    {
        DB::transaction(function () use ($admin, $slot, $path): void {
            PortalAsset::query()->insertOrIgnore(['slot' => $slot]);
            $asset = PortalAsset::query()->lockForUpdate()->findOrFail($slot);
            $previous = $asset->file_path;
            if ($previous === $path) {
                return;
            }

            $asset->update(['file_path' => $path, 'updated_by' => $admin->id]);
            AuditLog::record($path === null ? 'PORTAL_ASSET_REMOVED' : 'PORTAL_ASSET_UPLOADED', 'PortalAsset', details: ['slot' => $slot]);

            if ($previous !== null) {
                DB::afterCommit(fn () => rescue(fn () => Storage::disk('local')->delete($previous)));
            }
        });

        $this->assets->flush();
    }
}
