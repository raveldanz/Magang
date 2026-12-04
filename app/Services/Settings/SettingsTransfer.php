<?php

namespace App\Services\Settings;

use App\Http\Requests\Admin\Settings\SignatoryRequest;
use App\Models\Signatory;
use App\Services\Documents\SignatoryManager;
use App\Settings\SettingRegistry;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Ekspor dan impor berkas Pengaturan Sistem. Pejabat ikut diekspor tanpa gambar; saat impor
 * pejabat dibuat sebagai pejabat baru tanpa gambar setelah tinjauan disimpan.
 */
class SettingsTransfer
{
    private const FORMAT = 'sip-magang-pengaturan';

    private const VERSI = 1;

    private const MAX_SIGNATORIES = 50;

    public function __construct(
        private readonly SettingRegistry $registry,
        private readonly SystemSettings $settings,
        private readonly SettingsPage $page,
        private readonly SignatoryManager $signatories,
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
            'pejabat' => $this->exportSignatories(),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function exportSignatories(): array
    {
        try {
            if (! Schema::hasTable('signatories')) {
                return [];
            }

            return Signatory::query()->orderBy('starts_on')->orderBy('id')->get()
                ->map(function (Signatory $signatory) {
                    $row = $this->signatories->snapshot($signatory);
                    unset($row['id']);

                    return $row;
                })->all();
        } catch (\Throwable) {
            return [];
        }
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
        $pejabat = $this->parseSignatories($content['pejabat'] ?? [], $errors);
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

        $normalized = $this->page->normalize($accepted);

        $changes = [];
        foreach ($accepted as $key => $raw) {
            $definition = $this->registry->get($key);
            $value = $normalized[$key] ?? $raw;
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
                'impact_lines' => $this->page->impactLines($definition, $value),
                'used_in' => $definition->usedIn,
            ];
        }

        return ['changes' => $changes, 'ignored' => $ignored, 'pejabat' => $pejabat];
    }

    /**
     * @param  array<string, string>  $errors
     * @return array<int, array<string, mixed>>
     */
    private function parseSignatories(mixed $raw, array &$errors): array
    {
        if (! is_array($raw)) {
            return [];
        }

        if (count($raw) > self::MAX_SIGNATORIES) {
            $errors['berkas'] = sprintf('Berkas memuat terlalu banyak pejabat (maksimal %d).', self::MAX_SIGNATORIES);

            return [];
        }

        $result = [];
        foreach (array_values($raw) as $index => $row) {
            if (! is_array($row)) {
                $errors['pejabat.'.$index] = 'Data pejabat nomor '.($index + 1).' tidak valid.';

                continue;
            }

            $validator = Validator::make($row, SignatoryRequest::fieldRules());
            if ($validator->fails()) {
                $errors['pejabat.'.$index] = 'Data pejabat nomor '.($index + 1).' tidak valid: '.$validator->errors()->first();

                continue;
            }

            $result[] = array_intersect_key($row, array_flip(['name', 'position', 'rank', 'nip', 'mandate_text', 'is_acting', 'documents', 'starts_on', 'ends_on']));
        }

        return $result;
    }
}
