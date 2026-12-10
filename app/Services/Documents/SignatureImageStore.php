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

    /** Naikkan bila cara olah SignatureImageProcessor berubah, agar hasil lama dibuat ulang. */
    private const PREPARED_VERSION = 'v1';

    public function __construct(private readonly SignatureImageProcessor $processor) {}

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

    /**
     * Gambar siap tampil: latar dibuat transparan dan tepi kosong dipangkas. Hasil olahan disimpan
     * terpisah (berkas asli tidak diubah) dan dipakai ulang; bila gambar tidak dapat diolah,
     * gambar asli dipakai apa adanya beserta ukuran aslinya.
     *
     * @return array{uri:string,width:int,height:int}|null
     */
    public function prepared(?string $path): ?array
    {
        $contents = $this->contents($path);
        if ($contents === null) {
            return null;
        }

        $disk = Storage::disk('local');
        $preparedPath = 'signatures/rapi/'.pathinfo((string) $path, PATHINFO_FILENAME).'.'.self::PREPARED_VERSION.'.png';

        if (! $disk->exists($preparedPath)) {
            try {
                $result = $this->processor->normalize($contents);
            } catch (\Throwable $e) {
                report($e);
                $result = null;
            }

            if ($result !== null) {
                $disk->put($preparedPath, $result['png']);
            }
        }

        if ($disk->exists($preparedPath)) {
            $png = (string) $disk->get($preparedPath);
            $size = @getimagesizefromstring($png);
            if ($size !== false) {
                return ['uri' => 'data:image/png;base64,'.base64_encode($png), 'width' => (int) $size[0], 'height' => (int) $size[1]];
            }
        }

        $size = @getimagesizefromstring($contents);

        return [
            'uri' => 'data:'.$this->mime((string) $path).';base64,'.base64_encode($contents),
            'width' => $size !== false ? max(1, (int) $size[0]) : 1,
            'height' => $size !== false ? max(1, (int) $size[1]) : 1,
        ];
    }
}
