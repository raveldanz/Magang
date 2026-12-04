<?php

namespace App\Services\Documents;

use App\Models\AuditLog;
use App\Models\Signatory;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Support\Setting;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Tambah, ubah, dan hapus pejabat penandatangan, lengkap dengan revisi riwayat dan audit.
 */
class SignatoryManager
{
    public const REVISION_KEY = 'daftar.pejabat';

    public function __construct(private readonly SignatureImageStore $images) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $by, ?UploadedFile $signature = null, ?UploadedFile $stamp = null): Signatory
    {
        return DB::transaction(function () use ($data, $by, $signature, $stamp) {
            $signatory = new Signatory($this->attributes($data));
            $signatory->created_by = $by->id;
            $this->attachImages($signatory, $signature, $stamp);
            $signatory->save();
            $this->assertWetModeStillServed();

            $this->record($by, null, $this->snapshot($signatory));
            AuditLog::record('SIGNATORY_CREATE', 'Signatory', $signatory->id, ['name' => $signatory->name]);

            return $signatory;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Signatory $signatory, array $data, User $by, ?UploadedFile $signature = null, ?UploadedFile $stamp = null): Signatory
    {
        return DB::transaction(function () use ($signatory, $data, $by, $signature, $stamp) {
            $old = $this->snapshot($signatory);

            $signatory->fill($this->attributes($data));
            $this->attachImages($signatory, $signature, $stamp);
            $signatory->save();
            $this->assertWetModeStillServed();

            $this->record($by, $old, $this->snapshot($signatory));
            AuditLog::record('SIGNATORY_UPDATE', 'Signatory', $signatory->id, ['name' => $signatory->name]);

            return $signatory;
        });
    }

    public function delete(Signatory $signatory, User $by): void
    {
        DB::transaction(function () use ($signatory, $by) {
            $old = $this->snapshot($signatory);
            $signatory->delete();
            $this->assertWetModeStillServed();

            $this->record($by, $old, null);
            AuditLog::record('SIGNATORY_DELETE', 'Signatory', $signatory->id, ['name' => $signatory->name]);
        });
    }

    /**
     * Pada mode tanda tangan basah atau gabungan, setiap jenis dokumen harus tetap punya pejabat
     * aktif hari ini lengkap dengan gambar tanda tangan dan stempel. Dipanggil di dalam transaksi
     * setelah perubahan ditulis; bila gagal, pengecualian membatalkan seluruh perubahan.
     *
     * @throws ValidationException
     */
    private function assertWetModeStillServed(): void
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        foreach (['sertifikat', 'surat'] as $document) {
            $mode = Setting::get('dokumen.pengesahan.'.$document);

            if (! in_array($mode, ['basah', 'gabungan'], true)) {
                continue;
            }

            $active = Signatory::activeFor($document, $today);

            if (! $active || ! $active->hasImages()) {
                throw ValidationException::withMessages([
                    'pejabat' => sprintf(
                        'Mode pengesahan %s memakai tanda tangan basah. Pejabat aktif harus punya gambar tanda tangan dan stempel.',
                        $document
                    ),
                ]);
            }
        }
    }

    /**
     * Data baris tanpa jalur gambar (untuk revisi, ekspor, dan tampilan).
     *
     * @return array<string, mixed>
     */
    public function snapshot(Signatory $signatory): array
    {
        return [
            'id' => $signatory->id,
            'name' => $signatory->name,
            'position' => $signatory->position,
            'rank' => $signatory->rank,
            'nip' => $signatory->nip,
            'mandate_text' => $signatory->mandate_text,
            'is_acting' => (bool) $signatory->is_acting,
            'documents' => array_values($signatory->documents ?? []),
            'starts_on' => $signatory->starts_on?->format('Y-m-d'),
            'ends_on' => $signatory->ends_on?->format('Y-m-d'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        $text = fn (string $key) => ($value = trim((string) ($data[$key] ?? ''))) === '' ? null : $value;

        return [
            'name' => trim((string) $data['name']),
            'position' => trim((string) $data['position']),
            'rank' => $text('rank'),
            'nip' => $text('nip'),
            'mandate_text' => $text('mandate_text'),
            'is_acting' => filter_var($data['is_acting'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'documents' => array_values(array_unique((array) $data['documents'])),
            'starts_on' => $data['starts_on'],
            'ends_on' => ($data['ends_on'] ?? '') === '' ? null : $data['ends_on'],
        ];
    }

    private function attachImages(Signatory $signatory, ?UploadedFile $signature, ?UploadedFile $stamp): void
    {
        if ($signature) {
            $signatory->signature_path = $this->images->store($signature, 'tanda-tangan');
        }

        if ($stamp) {
            $signatory->stamp_path = $this->images->store($stamp, 'stempel');
        }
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
