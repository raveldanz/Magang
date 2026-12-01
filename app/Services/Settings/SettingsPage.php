<?php

namespace App\Services\Settings;

use App\Models\AuditLog;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Settings\ReadinessChecker;
use App\Settings\SettingDefinition;
use App\Settings\SettingRegistry;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

/**
 * Data dan aksi untuk halaman Pengaturan Sistem (semua keluaran berupa array, bukan model).
 */
class SettingsPage
{
    public function __construct(
        private readonly SettingRegistry $registry,
        private readonly SystemSettings $settings,
        private readonly ReadinessChecker $readiness,
    ) {}

    public function available(): bool
    {
        return $this->settings->available();
    }

    /**
     * @return array{groups: array<string, array<int, array<string, mixed>>>, warning: bool, search: array<int, array<string, mixed>>}
     */
    public function navigation(): array
    {
        $counts = $this->changedCounts();
        $groups = [];

        foreach ($this->registry->categories() as $category) {
            $groups[$category['group']][] = [
                'slug' => $category['slug'],
                'label' => $category['label'],
                'changed' => $counts[$category['slug']] ?? 0,
                'url' => route('admin.system_settings.show', ['category' => $category['slug']]),
            ];
        }

        $searchIndex = array_map(function (array $item) {
            $item['url'] = $this->searchUrl($item['url']);

            return $item;
        }, $this->registry->searchIndex());

        return [
            'groups' => $groups,
            'warning' => $this->readiness->warnings() !== [],
            'search' => $searchIndex,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function changedCounts(): array
    {
        $counts = [];

        foreach ($this->registry->definitions() as $definition) {
            if (! $this->settings->isDefault($definition->key)) {
                $counts[$definition->category] = ($counts[$definition->category] ?? 0) + 1;
            }
        }

        return $counts;
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $pending = SystemSettingRevision::pending()->with('user')->orderBy('effective_at')->get()
            ->filter(fn ($rev) => $this->registry->has($rev->key))
            ->map(fn ($rev) => $this->revisionRow($rev))
            ->values()->all();

        $recent = SystemSettingRevision::whereNotNull('applied_at')->with('user')
            ->whereIn('key', array_keys($this->registry->definitions()))
            ->latest('id')->limit(5)->get()
            ->map(fn ($rev) => $this->revisionRow($rev))->all();

        return [
            'warnings' => $this->readiness->warnings(),
            'pending' => $pending,
            'recent' => $recent,
            'preparation' => [
                ['label' => 'Pejabat', 'url' => route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'pejabat'])],
                ['label' => 'Logo kop', 'url' => route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'logo-kop'])],
                ['label' => 'Tema Sertifikat', 'url' => route('admin.certificates.index')],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function category(string $slug, ?string $section): ?array
    {
        $category = collect($this->registry->categories())->firstWhere('slug', $slug);
        if (! $category) {
            return null;
        }

        $sections = $category['sections'];
        $definitions = array_filter(
            $this->registry->definitions(),
            fn (SettingDefinition $d) => $d->category === $slug
        );

        if ($sections === [] && $definitions !== []) {
            $sections = ['' => $category['label']];
        }

        $tabs = [];
        foreach ($sections as $sectionSlug => $label) {
            $items = [];
            foreach ($definitions as $definition) {
                if ($definition->section === $sectionSlug || $sections === ['' => $category['label']]) {
                    $items[] = $this->itemRow($definition);
                }
            }
            $tabs[] = ['slug' => (string) $sectionSlug, 'label' => $label, 'items' => $items];
        }

        $active = array_key_exists((string) $section, $sections) ? (string) $section : (string) array_key_first($sections);

        return [
            'slug' => $slug,
            'label' => $category['label'],
            'group' => $category['group'],
            'tabs' => $tabs,
            'active' => $active,
            'empty' => $definitions === [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function itemRow(SettingDefinition $definition): array
    {
        $value = $this->settings->get($definition->key);

        return [
            'key' => $definition->key,
            'label' => $definition->label,
            'help' => $definition->help,
            'type' => $definition->type,
            'options' => $definition->type === 'select' ? $definition->options : [],
            'placeholders' => $definition->type === 'template' ? ($definition->options['placeholders'] ?? []) : [],
            'value' => $value,
            'default' => $definition->default,
            'is_default' => $this->settings->isDefault($definition->key),
            'used_in' => $definition->usedIn,
            'risky' => $definition->risky,
        ];
    }

    /**
     * Ubah isian formulir menjadi tipe sesuai definisi (kunci tak dikenal dibuang).
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function normalize(array $input): array
    {
        $result = [];

        foreach ($input as $key => $value) {
            if (! is_string($key) || ! $this->registry->has($key)) {
                continue;
            }

            $definition = $this->registry->get($key);
            $result[$key] = match ($definition->type) {
                'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                'int' => is_numeric($value) ? (int) $value : $value,
                'template' => is_scalar($value) ? str_replace(["\r\n", "\r"], "\n", (string) $value) : '',
                default => is_scalar($value) ? (string) $value : '',
            };
        }

        return $result;
    }

    /**
     * Butir yang nilainya berbeda dari nilai berlaku sekarang.
     *
     * @param  array<string, mixed>  $submitted
     * @param  array<string, mixed>  $expected
     * @return array<int, array<string, mixed>>
     */
    public function diff(array $submitted, array $expected): array
    {
        $rows = [];

        foreach ($this->normalize($submitted) as $key => $new) {
            $definition = $this->registry->get($key);
            $old = $this->settings->get($key);

            if ($old === $new) {
                continue;
            }

            $rows[] = [
                'key' => $key,
                'label' => $definition->label,
                'old' => $old,
                'new' => $new,
                'old_text' => $this->display($definition, $old),
                'new_text' => $this->display($definition, $new),
                'expected' => $expected[$key] ?? $old,
                'risky' => $definition->risky,
                'impact' => $definition->impact,
                'used_in' => $definition->usedIn,
            ];
        }

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $settings
     * @param  array<string, mixed>  $expected
     * @return array{count: int, scheduled: bool, date: ?string}
     */
    public function store(array $settings, array $expected, User $by, ?string $date, ?string $note): array
    {
        $changes = $this->normalize($settings);
        $effectiveAt = $date ? Carbon::parse($date, 'Asia/Jakarta')->startOfDay() : null;

        $revisions = $this->settings->save($changes, $by, $effectiveAt, $note, $this->normalize($expected));

        $scheduled = $revisions->contains(fn ($rev) => $rev->applied_at === null);
        if ($scheduled) {
            AuditLog::record('SYSTEM_SETTING_SCHEDULE', 'SystemSetting', null, [
                'keys' => array_keys($changes),
                'effective_at' => optional($effectiveAt)->toIso8601String(),
            ]);
        }

        return ['count' => $revisions->count(), 'scheduled' => $scheduled, 'date' => $effectiveAt?->translatedFormat('d F Y')];
    }

    public function revert(SystemSettingRevision $revision, User $by): void
    {
        if ($revision->applied_at === null || ! $this->registry->has($revision->key)) {
            throw ValidationException::withMessages(['revision' => 'Hanya perubahan yang sudah berlaku yang dapat dikembalikan.']);
        }

        $this->settings->revert($revision, $by);
    }

    public function cancel(SystemSettingRevision $revision, User $by): bool
    {
        $cancelled = $this->settings->cancel($revision, $by);

        if ($cancelled) {
            AuditLog::record('SYSTEM_SETTING_CANCEL', 'SystemSetting', $revision->id, ['key' => $revision->key]);
        }

        return $cancelled;
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>, paginator: LengthAwarePaginator, categories: array<int, array<string, string>>}
     */
    public function history(?string $category): array
    {
        $keys = array_keys(array_filter(
            $this->registry->definitions(),
            fn (SettingDefinition $d) => $category === null || $d->category === $category
        ));

        $paginator = SystemSettingRevision::with('user')->whereIn('key', $keys)
            ->latest('id')->paginate(20)->withQueryString();

        return [
            'rows' => collect($paginator->items())->map(fn ($rev) => $this->revisionRow($rev))->all(),
            'paginator' => $paginator,
            'categories' => array_map(fn ($c) => ['slug' => $c['slug'], 'label' => $c['label']], $this->registry->categories()),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function revisionRow(SystemSettingRevision $rev): array
    {
        $definition = $this->registry->get($rev->key);
        $status = $rev->cancelled_at ? 'Dibatalkan' : ($rev->applied_at ? 'Berlaku' : 'Terjadwal');

        return [
            'id' => $rev->id,
            'label' => $definition->label,
            'old_text' => $this->display($definition, $rev->old_value),
            'new_text' => $this->display($definition, $rev->new_value),
            'user' => $rev->user?->name ?? '-',
            'status' => $status,
            'effective_at' => optional($rev->effective_at)->timezone('Asia/Jakarta')->format('d-m-Y'),
            'created_at' => optional($rev->created_at)->timezone('Asia/Jakarta')->format('d-m-Y H:i'),
            'can_revert' => $rev->applied_at !== null && $rev->cancelled_at === null,
            'can_cancel' => $rev->applied_at === null && $rev->cancelled_at === null,
        ];
    }

    public function display(SettingDefinition $definition, mixed $value): string
    {
        if ($value === null) {
            return 'Bawaan';
        }

        return match ($definition->type) {
            'bool' => $value ? 'Aktif' : 'Nonaktif',
            'select' => (string) ($definition->options[$value] ?? $value),
            default => (string) $value,
        };
    }

    private function searchUrl(string $legacyUrl): string
    {
        $path = parse_url($legacyUrl, PHP_URL_PATH) ?: '';
        $fragment = parse_url($legacyUrl, PHP_URL_FRAGMENT);
        $category = basename($path);

        return route('admin.system_settings.show', array_filter(['category' => $category, 'section' => $fragment]));
    }
}
