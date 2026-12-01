<?php

namespace App\Settings;

use App\Models\Signatory;
use App\Services\Documents\TemplateRenderer;
use Carbon\CarbonInterface;

class SettingGuards
{
    private const MODE_KEYS = [
        'dokumen.pengesahan.sertifikat' => 'sertifikat',
        'dokumen.pengesahan.surat' => 'surat',
    ];

    private const MESSAGE = 'Mode tanda tangan basah butuh pejabat aktif dengan gambar tanda tangan dan stempel. Lengkapi di Dokumen › Pejabat.';

    public function __construct(private readonly SettingRegistry $registry = new SettingRegistry) {}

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

        foreach ($changes as $key => $value) {
            if (! $this->registry->has($key) || ! is_string($value)) {
                continue;
            }

            $definition = $this->registry->get($key);
            if ($definition->type !== 'template') {
                continue;
            }

            $allowed = $definition->options['placeholders'] ?? [];
            $unknown = TemplateRenderer::unknownPlaceholders($value, $allowed);

            if ($unknown !== []) {
                $errors[$key] = sprintf(
                    'Isian {%s} tidak dikenal. Isian yang bisa dipakai: %s.',
                    implode('}, {', $unknown),
                    $allowed === [] ? 'tidak ada' : implode(', ', $allowed)
                );
            }
        }

        return $errors;
    }
}
