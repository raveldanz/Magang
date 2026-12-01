<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class DocumentLogo extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'separator_before' => 'boolean',
        'visible' => 'boolean',
        'starts_on' => 'date',
        'ends_on' => 'date',
    ];

    /**
     * Sama persis dengan markup kop di resources/views/certificates/partials/sheets.blade.php;
     * dipakai sebagai data awal migrasi DAN oleh salinan "legacy" yang tidak membaca DB.
     */
    public const DEFAULTS = [
        'sertifikat' => [
            ['path' => 'images/certificates/logo_surabaya.png', 'alt' => 'Pemerintah Kota Surabaya', 'height_px' => 40],
            ['path' => 'images/certificates/logo_dispusip.png', 'alt' => 'Dispusip Kota Surabaya', 'height_px' => 40],
            ['path' => 'images/certificates/logo_berakhlak.png', 'alt' => 'BerAKHLAK', 'height_px' => 30],
            ['path' => 'images/certificates/logo_bangga_melayani.png', 'alt' => 'Bangga Melayani Bangsa', 'height_px' => 34],
            ['path' => 'images/certificates/logo_zona_integritas.png', 'alt' => 'Zona Integritas', 'height_px' => 30],
            ['path' => 'images/certificates/logo_surabaya_wordmark.png', 'alt' => 'Surabaya City of Heroes', 'height_px' => 27, 'separator_before' => true],
        ],
        'transkrip' => [
            ['path' => 'images/certificates/logo_surabaya.png', 'alt' => 'Pemerintah Kota Surabaya', 'height_px' => 44],
            ['path' => 'images/certificates/logo_dispusip.png', 'alt' => 'Dinas Perpustakaan dan Kearsipan', 'height_px' => 44],
        ],
    ];

    /**
     * Logo yang tampil untuk jenis dokumen pada tanggal tertentu: visible, dalam rentang
     * starts_on/ends_on, urut sort. Gagal aman: koleksi kosong bila tabel belum ada atau error.
     */
    public static function forDocument(string $document, CarbonInterface $date): Collection
    {
        if (! Schema::hasTable('document_logos')) {
            return new Collection;
        }

        try {
            return static::query()
                ->where('document', $document)
                ->where('visible', true)
                ->where(function ($query) use ($date) {
                    $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', $date);
                })
                ->where(function ($query) use ($date) {
                    $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', $date);
                })
                ->orderBy('sort')
                ->get();
        } catch (\Throwable) {
            return new Collection;
        }
    }

    public function url(): string
    {
        return $this->source === 'unggahan' ? asset('storage/'.$this->path) : asset($this->path);
    }
}
