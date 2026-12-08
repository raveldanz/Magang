<?php

namespace App\Settings;

use App\Models\Signatory;
use App\Support\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

final class ReadinessChecker
{
    private const DOCUMENTS = ['sertifikat', 'surat'];

    private const WARNING_DAYS = 30;

    /**
     * Peringatan kesiapan pengaturan dokumen:
     * (a) mode basah/gabungan dipilih tapi pejabat aktif belum punya gambar tanda tangan/stempel,
     * (b) pejabat suatu dokumen akan berakhir dalam 30 hari tanpa penerus yang mulai setelahnya,
     * (c) pejabat suatu dokumen sudah berakhir dan tidak ada pejabat aktif lain untuknya.
     * Gagal aman: kembalikan [] bila tabel pejabat belum ada atau terjadi kesalahan basis data.
     *
     * @return array<int, array{message: string, detail: string, url: string}>
     */
    public function warnings(): array
    {
        if (! Schema::hasTable('signatories')) {
            return [];
        }

        try {
            $today = Carbon::now();
            $warnings = [];

            foreach (self::DOCUMENTS as $document) {
                $warnings = array_merge($warnings, $this->checkMissingImages($document, $today));
                $warnings = array_merge($warnings, $this->checkEndingSoon($document, $today));
                $warnings = array_merge($warnings, $this->checkExpiredWithoutActive($document, $today));
            }

            return $warnings;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array{message: string, detail: string, url: string}>
     */
    private function checkMissingImages(string $document, Carbon $today): array
    {
        $modeKey = $document === 'sertifikat' ? 'dokumen.pengesahan.sertifikat' : 'dokumen.pengesahan.surat';
        $mode = Setting::get($modeKey);

        if (! in_array($mode, ['basah', 'gabungan'], true)) {
            return [];
        }

        $active = Signatory::activeFor($document, $today);

        if (! $active) {
            return [[
                'message' => sprintf('Belum ada pejabat aktif untuk %s', $this->label($document)),
                'detail' => sprintf(
                    'Mode pengesahan %s memakai tanda tangan basah, tetapi belum ada pejabat aktif yang bertugas hari ini.',
                    $this->label($document)
                ),
                'url' => $this->url(),
            ]];
        }

        if (! $active->hasImages()) {
            return [[
                'message' => sprintf('Pejabat %s belum punya gambar tanda tangan/stempel', $this->label($document)),
                'detail' => sprintf(
                    'Mode pengesahan %s memerlukan gambar tanda tangan dan stempel, tetapi %s belum mengunggahnya.',
                    $this->label($document),
                    $active->name
                ),
                'url' => $this->url(),
            ]];
        }

        return [];
    }

    /**
     * @return array<int, array{message: string, detail: string, url: string}>
     */
    private function checkEndingSoon(string $document, Carbon $today): array
    {
        $active = Signatory::activeFor($document, $today);

        if (! $active || $active->ends_on === null) {
            return [];
        }

        $daysLeft = $today->copy()->startOfDay()->diffInDays($active->ends_on, false);

        if ($daysLeft < 0 || $daysLeft > self::WARNING_DAYS) {
            return [];
        }

        $hasSuccessor = $this->hasSuccessor($document, $active);

        if ($hasSuccessor) {
            return [];
        }

        return [[
            'message' => sprintf('Masa tugas pejabat %s hampir berakhir', $this->label($document)),
            'detail' => sprintf(
                'Masa tugas %s untuk dokumen %s berakhir %s tanpa penerus yang sudah ditetapkan.',
                $active->name,
                $this->label($document),
                $active->ends_on->translatedFormat('d M Y')
            ),
            'url' => $this->url(),
        ]];
    }

    /**
     * @return array<int, array{message: string, detail: string, url: string}>
     */
    private function checkExpiredWithoutActive(string $document, Carbon $today): array
    {
        if (Signatory::activeFor($document, $today) !== null) {
            return [];
        }

        $hasAny = Signatory::query()
            ->where('ends_on', '<', $today->toDateString())
            ->get()
            ->contains(fn (Signatory $signatory) => in_array($document, $signatory->documents ?? [], true));

        if (! $hasAny) {
            return [];
        }

        return [[
            'message' => sprintf('Tidak ada pejabat aktif untuk %s', $this->label($document)),
            'detail' => sprintf('Masa tugas pejabat %s sebelumnya sudah berakhir dan belum ada penggantinya.', $this->label($document)),
            'url' => $this->url(),
        ]];
    }

    private function hasSuccessor(string $document, Signatory $current): bool
    {
        // Penerus: pejabat lain yang masih bertugas setelah masa tugas pejabat ini berakhir
        // (mulai kemudian, atau tumpang tindih seperti Plt, selama tanggal akhirnya lebih akhir/terbuka).
        return Signatory::query()
            ->where('id', '!=', $current->id)
            ->where(function ($query) use ($current) {
                $query->whereNull('ends_on')->orWhereDate('ends_on', '>', $current->ends_on);
            })
            ->get()
            ->contains(fn (Signatory $signatory) => in_array($document, $signatory->documents ?? [], true));
    }

    private function label(string $document): string
    {
        return $document === 'sertifikat' ? 'sertifikat/transkrip' : 'surat penerimaan';
    }

    private function url(): string
    {
        return '/admin/pengaturan-sistem/dokumen#pejabat';
    }
}
