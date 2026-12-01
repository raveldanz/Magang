<?php

namespace App\Services\Settings;

use App\Settings\SettingRegistry;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Ekspor dan impor berkas Pengaturan Sistem (tanpa pejabat/gambar untuk saat ini).
 */
class SettingsTransfer
{
    private const FORMAT = 'sip-magang-pengaturan';

    private const VERSI = 1;

    public function __construct(
        private readonly SettingRegistry $registry,
        private readonly SystemSettings $settings,
        private readonly SettingsPage $page,
    ) {}

    /**
     * @return array{format: string, versi: int, dibuat: string, pengaturan: array<string, mixed>, pejabat: array<int, mixed>}
     */
    public function export(): array
    {
        return [
            'format' => self::FORMAT,
            'versi' => self::VERSI,
            'dibuat' => now()->toIso8601String(),
            'pengaturan' => $this->settings->stored(),
            'pejabat' => [],
        ];
    }

    public function filename(): string
    {
        return sprintf('pengaturan-sip-magang-%s.json', now()->format('Ymd'));
    }

    /**
     * @return array{changes: array<int, array<string, mixed>>, ignored: array<int, string>, pejabat: array<int, mixed>}
     */
    public function parse(UploadedFile $file): array
    {
        $content = json_decode(file_get_contents($file->getRealPath()) ?: '', true);

        if (! is_array($content) || ($content['format'] ?? null) !== self::FORMAT || ($content['versi'] ?? null) !== self::VERSI) {
            throw ValidationException::withMessages([
                'berkas' => 'Berkas bukan ekspor Pengaturan Sistem SIP-MAGANG.',
            ]);
        }

        $pengaturan = $content['pengaturan'] ?? [];
        $pengaturan = is_array($pengaturan) ? $pengaturan : [];

        $ignored = [];
        $accepted = [];

        foreach ($pengaturan as $key => $value) {
            if (! is_string($key) || ! $this->registry->has($key)) {
                $ignored[] = (string) $key;

                continue;
            }

            $accepted[$key] = $value;
        }

        $errors = [];
        foreach ($accepted as $key => $value) {
            $definition = $this->registry->get($key);
            $validator = Validator::make(['v' => $value], ['v' => $definition->rules]);
            if ($validator->fails()) {
                $errors['settings.'.$key] = $validator->errors()->first('v');
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $changes = [];
        foreach ($accepted as $key => $value) {
            $definition = $this->registry->get($key);
            $old = $this->settings->get($key);

            if ($old === $value) {
                continue;
            }

            $changes[] = [
                'key' => $key,
                'label' => $definition->label,
                'old' => $old,
                'new' => $value,
                'old_text' => $this->page->display($definition, $old),
                'new_text' => $this->page->display($definition, $value),
                'expected' => $old,
                'risky' => $definition->risky,
                'impact' => $definition->impact,
                'used_in' => $definition->usedIn,
            ];
        }

        return ['changes' => $changes, 'ignored' => $ignored, 'pejabat' => []];
    }
}
