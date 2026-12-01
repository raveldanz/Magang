<?php

namespace App\Settings;

use App\Models\Signatory;
use Carbon\CarbonInterface;

class SettingGuards
{
    private const MODE_KEYS = [
        'dokumen.pengesahan.sertifikat' => 'sertifikat',
        'dokumen.pengesahan.surat' => 'surat',
    ];

    private const MESSAGE = 'Mode tanda tangan basah butuh pejabat aktif dengan gambar tanda tangan dan stempel. Lengkapi di Dokumen › Pejabat.';

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, string>
     */
    public function check(array $changes, CarbonInterface $at): array
    {
        $errors = [];

        foreach (self::MODE_KEYS as $key => $document) {
            if (! array_key_exists($key, $changes) || ! in_array($changes[$key], ['basah', 'gabungan'], true)) {
                continue;
            }

            $active = Signatory::activeFor($document, $at);

            if ($active === null || ! $active->hasImages()) {
                $errors[$key] = self::MESSAGE;
            }
        }

        return $errors;
    }
}
