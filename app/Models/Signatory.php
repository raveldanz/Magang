<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class Signatory extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'documents' => 'array',
        'is_acting' => 'boolean',
        'starts_on' => 'date',
        'ends_on' => 'date',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function hasImages(): bool
    {
        return ! empty($this->signature_path) && ! empty($this->stamp_path);
    }

    /**
     * Pejabat yang berwenang menandatangani jenis dokumen pada tanggal tertentu:
     * masih dalam masa tugas, mengutamakan Plt (is_acting) lalu starts_on terbaru.
     * Gagal aman: kembalikan null bila tabel belum ada atau terjadi kesalahan basis data.
     */
    public static function activeFor(string $document, CarbonInterface $date): ?self
    {
        if (! Schema::hasTable('signatories')) {
            return null;
        }

        try {
            $candidates = static::query()
                ->whereDate('starts_on', '<=', $date)
                ->where(function (Builder $query) use ($date) {
                    $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', $date);
                })
                ->orderByDesc('is_acting')
                ->orderByDesc('starts_on')
                ->get();
        } catch (\Throwable) {
            return null;
        }

        return $candidates->first(fn (self $signatory) => in_array($document, $signatory->documents ?? [], true));
    }
}
