<?php

namespace App\Services\Documents;

use App\Models\AuditLog;
use App\Models\DocumentLogo;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Support\SafeUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Tambah, ubah, hapus, dan urutkan logo kop sertifikat/transkrip, lengkap dengan revisi
 * riwayat (kunci 'daftar.logo', selalu berlaku langsung) dan audit. Sama persis dengan pola
 * SignatoryManager untuk 'daftar.pejabat'.
 */
class LogoManager
{
    public const REVISION_KEY = 'daftar.logo';

    public const DOCUMENTS = ['sertifikat', 'transkrip'];

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $by, UploadedFile $image): DocumentLogo
    {
        return DB::transaction(function () use ($data, $by, $image) {
            $logo = new DocumentLogo($this->attributes($data));
            $logo->source = 'unggahan';
            $logo->path = $this->storeImage($image);
            $logo->sort = $this->nextSort($logo->document);
            $logo->save();

            $this->record($by, null, $this->snapshot($logo));
            AuditLog::record('DOCUMENT_LOGO_CREATE', 'DocumentLogo', $logo->id, ['alt' => $logo->alt, 'document' => $logo->document]);

            return $logo;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(DocumentLogo $logo, array $data, User $by, ?UploadedFile $image = null): DocumentLogo
    {
        return DB::transaction(function () use ($logo, $data, $by, $image) {
            if ($image && $logo->source === 'bawaan') {
                throw ValidationException::withMessages(['image' => 'Gambar logo bawaan tidak dapat diganti. Tambahkan logo baru lalu sembunyikan logo bawaan.']);
            }

            $old = $this->snapshot($logo);

            // Jenis dokumen sebuah logo tidak berubah lewat ubah; abaikan 'document' dari input.
            $logo->fill(Arr::except($this->attributes($data), ['document']));
            // File gambar lama sengaja dibiarkan: snapshot dokumen terbit bisa masih merujuknya.
            if ($image) {
                $logo->path = $this->storeImage($image);
            }
            $logo->save();

            $this->record($by, $old, $this->snapshot($logo));
            AuditLog::record('DOCUMENT_LOGO_UPDATE', 'DocumentLogo', $logo->id, ['alt' => $logo->alt, 'document' => $logo->document]);

            return $logo;
        });
    }

    public function delete(DocumentLogo $logo, User $by): void
    {
        if ($logo->source === 'bawaan') {
            throw ValidationException::withMessages(['logo' => 'Logo bawaan tidak dapat dihapus, hanya disembunyikan atau diberi tanggal berakhir.']);
        }

        // File gambar sengaja tidak dihapus dari disk: snapshot dokumen terbit bisa masih merujuknya.
        DB::transaction(function () use ($logo, $by) {
            $old = $this->snapshot($logo);
            $logo->delete();

            $this->record($by, $old, null);
            AuditLog::record('DOCUMENT_LOGO_DELETE', 'DocumentLogo', $logo->id, ['alt' => $old['alt'], 'document' => $old['document']]);
        });
    }

    /**
     * @param  array<int, int>  $ids  id logo milik $document, berurutan sesuai tampilan yang diinginkan
     */
    public function reorder(string $document, array $ids, User $by): void
    {
        $ids = array_values(array_map('intval', $ids));
        $expected = DocumentLogo::where('document', $document)->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
        $given = collect($ids)->sort()->values()->all();

        if ($given !== $expected) {
            throw ValidationException::withMessages(['ids' => 'Daftar logo untuk diurutkan harus mencakup semua logo dokumen ini, tanpa logo dokumen lain.']);
        }

        DB::transaction(function () use ($document, $ids, $by) {
            $logos = DocumentLogo::where('document', $document)->get()->keyBy('id');

            foreach (array_values($ids) as $sort => $id) {
                $logos->get($id)?->update(['sort' => $sort]);
            }

            $this->record($by, null, ['document' => $document, 'ids' => array_values($ids)]);
            AuditLog::record('DOCUMENT_LOGO_REORDER', 'DocumentLogo', null, ['document' => $document, 'ids' => array_values($ids)]);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function snapshot(DocumentLogo $logo): array
    {
        return [
            'id' => $logo->id,
            'document' => $logo->document,
            'source' => $logo->source,
            'path' => $logo->path,
            'alt' => $logo->alt,
            'height_px' => $logo->height_px,
            'separator_before' => (bool) $logo->separator_before,
            'sort' => $logo->sort,
            'visible' => (bool) $logo->visible,
            'starts_on' => $logo->starts_on?->format('Y-m-d'),
            'ends_on' => $logo->ends_on?->format('Y-m-d'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        return [
            'document' => $data['document'],
            'alt' => trim((string) $data['alt']),
            'height_px' => (int) $data['height_px'],
            'separator_before' => filter_var($data['separator_before'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'visible' => filter_var($data['visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'starts_on' => ($data['starts_on'] ?? '') === '' ? null : $data['starts_on'],
            'ends_on' => ($data['ends_on'] ?? '') === '' ? null : $data['ends_on'],
        ];
    }

    private function storeImage(UploadedFile $image): string
    {
        $extension = SafeUpload::extension($image, ['png', 'jpg', 'jpeg', 'webp'], 'png');
        $path = 'document-logos/'.Str::uuid()->toString().'.'.$extension;

        Storage::disk('public')->put($path, (string) file_get_contents($image->getRealPath()));

        return $path;
    }

    private function nextSort(string $document): int
    {
        return (int) (DocumentLogo::where('document', $document)->max('sort') ?? -1) + 1;
    }

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    private function record(User $by, ?array $old, ?array $new): void
    {
        SystemSettingRevision::create([
            'key' => self::REVISION_KEY,
            'old_value' => $old,
            'new_value' => $new,
            'user_id' => $by->id,
            'note' => null,
            'effective_at' => now(),
            'applied_at' => now(),
        ]);
    }
}
