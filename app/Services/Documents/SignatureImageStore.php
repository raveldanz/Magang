<?php

namespace App\Services\Documents;

use App\Support\SafeUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan gambar tanda tangan dan stempel di disk privat `local`.
 * Berkas lama tidak pernah ditimpa atau dihapus: setiap unggahan mendapat nama baru.
 */
class SignatureImageStore
{
    public const KINDS = ['tanda-tangan', 'stempel'];

    private const MIMES = ['png' => 'image/png', 'jpg' => 'image/jpeg'];

    public function store(UploadedFile $file, string $kind): string
    {
        if (! in_array($kind, self::KINDS, true)) {
            throw new \InvalidArgumentException('Jenis gambar tidak dikenal.');
        }

        $extension = SafeUpload::extension($file, ['png', 'jpg', 'jpeg'], 'png');
        $path = 'signatures/'.Str::uuid()->toString().'.'.$extension;

        Storage::disk('local')->put($path, (string) file_get_contents($file->getRealPath()));

        return $path;
    }

    public function exists(?string $path): bool
    {
        return ! empty($path) && Storage::disk('local')->exists($path);
    }

    public function contents(?string $path): ?string
    {
        if (! $this->exists($path)) {
            return null;
        }

        return Storage::disk('local')->get($path);
    }

    public function mime(string $path): string
    {
        return self::MIMES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    }

    public function dataUri(?string $path): ?string
    {
        $contents = $this->contents($path);

        if ($contents === null) {
            return null;
        }

        return 'data:'.$this->mime((string) $path).';base64,'.base64_encode($contents);
    }
}
