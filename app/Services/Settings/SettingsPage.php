<?php

namespace App\Services\Settings;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\DocumentLogo;
use App\Models\Evaluation;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Signatory;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Documents\LogoManager;
use App\Services\Documents\SignatoryManager;
use App\Settings\Impact\DplImpact;
use App\Settings\ReadinessChecker;
use App\Settings\SettingDefinition;
use App\Settings\SettingRegistry;
use App\Support\ApplicationApprovalPolicy;
use App\Support\RoleWorkflow;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        private readonly SignatoryManager $signatories,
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
                'int' => filter_var($value, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE) ?? $value,
                'template', 'textarea' => is_scalar($value) ? str_replace(["\r\n", "\r"], "\n", (string) $value) : '',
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
                'impact_lines' => $this->impactLines($definition, $new),
                'used_in' => $definition->usedIn,
            ];
        }

        return $rows;
    }

    /**
     * Rincian dampak yang dihitung dari data (bukan dari tampilan), misalnya jumlah peserta
     * yang terdampak bila penilaian DPL dimatikan.
     *
     * @return list<string>
     */
    public function impactLines(SettingDefinition $definition, mixed $new): array
    {
        if ($definition->impact === 'dpl' && $new === false) {
            return app(DplImpact::class)->summarize(false);
        }

        if ($definition->impact === 'grade-scale') {
            $pending = Evaluation::query()
                ->where(fn ($query) => $query->whereNull('grade')->orWhere('grade', ''))
                ->where(fn ($query) => $query->whereNull('final_score')->orWhere('final_score', 0))
                ->count();

            return [
                number_format($pending, 0, ',', '.').' lembar penilaian belum memiliki nilai akhir tersimpan.',
                'Nilai akhir yang sudah tersimpan dan dokumen yang sudah terbit tetap memakai skala sebelumnya.',
            ];
        }

        if ($definition->impact === 'completion-policy') {
            $pending = Application::query()->whereIn('status', ['accepted', 'active'])->count();

            return [number_format($pending, 0, ',', '.').' peserta diterima atau aktif dapat terdampak. Status peserta yang sudah lulus tetap berlaku.'];
        }

        if ($definition->impact === 'role-workflow') {
            return $this->roleWorkflowImpact($definition->key);
        }

        return [];
    }

    private function roleWorkflowImpact(string $key): array
    {
        return match ($key) {
            RoleWorkflow::INSTITUTION_ADMIN => [User::where('role', 'universitas')->count().' akun Admin Kampus/Sekolah akan mengikuti pengaturan ini.'],
            RoleWorkflow::ADVISOR_APPROVAL => ['Pengaturan berlaku untuk pendaftaran baru. Akun yang sedang menunggu tetap memerlukan persetujuan.'],
            RoleWorkflow::LOGBOOK_AUTO_APPROVE, RoleWorkflow::LOGBOOK_REVIEW_DAYS => [
                Logbook::where('status', 'pending')->whereHas('placement.application', fn ($query) => $query->where('status', 'active'))->count().' logbook memiliki pemeriksaan lapangan tertunda pada peserta aktif.',
            ],
            RoleWorkflow::CERTIFICATE_AUTO_ISSUE, RoleWorkflow::CERTIFICATE_APPROVAL => [
                Placement::whereDoesntHave('certificate')->whereHas('application', fn ($query) => $query->where('status', 'completed'))->count().' peserta lulus belum memiliki rekaman sertifikat.',
            ],
            ApplicationApprovalPolicy::MODE, ApplicationApprovalPolicy::DELEGATE => [
                Application::where('status', 'pending')->count().' pengajuan dalam verifikasi awal dan '.Application::where('status', 'waiting_approval')->count().' pengajuan menunggu persetujuan akhir.',
            ],
            default => [],
        };
    }

    /**
     * @param  array<string, mixed>  $settings
     * @param  array<string, mixed>  $expected
     * @param  array<int, array<string, mixed>>  $pejabat
     * @return array{count: int, scheduled: bool, date: ?string}
     */
    public function store(array $settings, array $expected, User $by, ?string $date, ?string $note, array $pejabat = []): array
    {
        $changes = $this->normalize($settings);
        $effectiveAt = $date ? Carbon::parse($date, 'Asia/Jakarta')->startOfDay() : null;

        $revisions = collect();
        $imported = 0;

        // Pengaturan dan pejabat hasil impor disimpan dalam satu transaksi: gagal di salah satu
        // membatalkan semuanya. Pejabat impor dibuat tanpa gambar dan berlaku sekarang.
        try {
            DB::transaction(function () use ($changes, $expected, $by, $effectiveAt, $note, $pejabat, &$revisions, &$imported) {
                if ($changes !== []) {
                    $revisions = $this->settings->save($changes, $by, $effectiveAt, $note, $this->normalize($expected));
                }

                foreach ($pejabat as $row) {
                    if ($this->signatoryExists($row)) {
                        continue;
                    }

                    $this->signatories->create($row, $by);
                    $imported++;
                }
            });
        } finally {
            // Isi cache dibaca di dalam transaksi; buang supaya tidak menyimpan keadaan yang dibatalkan.
            $this->settings->flush();
        }

        $scheduled = $revisions->contains(fn ($rev) => $rev->applied_at === null);
        if ($scheduled) {
            AuditLog::record('SYSTEM_SETTING_SCHEDULE', 'SystemSetting', null, [
                'keys' => array_keys($changes),
                'effective_at' => optional($effectiveAt)->toIso8601String(),
            ]);
        }

        return ['count' => $revisions->count() + $imported, 'scheduled' => $scheduled, 'date' => $effectiveAt?->translatedFormat('d F Y')];
    }

    /**
     * Pejabat yang sama persis (nama, jabatan, dokumen, tanggal mulai) sudah ada: lewati saat impor.
     *
     * @param  array<string, mixed>  $row
     */
    private function signatoryExists(array $row): bool
    {
        $documents = array_values(array_unique((array) ($row['documents'] ?? [])));
        sort($documents);

        return Signatory::query()
            ->where('name', trim((string) ($row['name'] ?? '')))
            ->where('position', trim((string) ($row['position'] ?? '')))
            ->whereDate('starts_on', $row['starts_on'] ?? null)
            ->get()
            ->contains(function (Signatory $signatory) use ($documents) {
                $existing = array_values(array_unique($signatory->documents ?? []));
                sort($existing);

                return $existing === $documents;
            });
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

        if ($category === null || $category === 'dokumen') {
            $keys[] = SignatoryManager::REVISION_KEY;
            $keys[] = LogoManager::REVISION_KEY;
        }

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
        $status = $rev->cancelled_at ? 'Dibatalkan' : ($rev->applied_at ? 'Berlaku' : 'Terjadwal');
        $known = $this->registry->has($rev->key);
        $definition = $known ? $this->registry->get($rev->key) : null;
        $isLogo = $rev->key === LogoManager::REVISION_KEY;

        return [
            'id' => $rev->id,
            'label' => $definition?->label ?? ($isLogo ? 'Logo kop' : 'Pejabat penandatangan'),
            'old_text' => $definition ? $this->display($definition, $rev->old_value) : ($isLogo ? $this->logoText($rev->old_value) : $this->signatoryText($rev->old_value)),
            'new_text' => $definition ? $this->display($definition, $rev->new_value) : ($isLogo ? $this->logoText($rev->new_value) : $this->signatoryText($rev->new_value)),
            'user' => $rev->user?->name ?? '-',
            'status' => $status,
            'effective_at' => optional($rev->effective_at)->timezone('Asia/Jakarta')->format('d-m-Y'),
            'created_at' => optional($rev->created_at)->timezone('Asia/Jakarta')->format('d-m-Y H:i'),
            'can_revert' => $known && $rev->applied_at !== null && $rev->cancelled_at === null,
            'can_cancel' => $known && $rev->applied_at === null && $rev->cancelled_at === null,
        ];
    }

    private function logoText(mixed $value): string
    {
        if (! is_array($value)) {
            return 'Tidak ada';
        }

        if (array_key_exists('ids', $value)) {
            return sprintf('Urutan %s diperbarui', $value['document'] ?? '-');
        }

        return trim(($value['alt'] ?? '-').' ('.($value['document'] ?? '-').')');
    }

    private function signatoryText(mixed $value): string
    {
        if (! is_array($value)) {
            return 'Tidak ada';
        }

        $text = trim(($value['name'] ?? '-').', '.($value['position'] ?? '-'));
        if (! empty($value['is_acting'])) {
            $text .= ' (Plt)';
        }

        $documents = implode(' dan ', (array) ($value['documents'] ?? []));
        $period = Carbon::parse($value['starts_on'] ?? now())->format('d-m-Y')
            .(empty($value['ends_on']) ? '' : ' s.d. '.Carbon::parse($value['ends_on'])->format('d-m-Y'));

        return sprintf('%s, %s, %s', $text, $documents, $period);
    }

    /**
     * Daftar pejabat untuk bagian Pejabat (aktif, terjadwal, atau berakhir menurut tanggal hari ini).
     *
     * @return array<int, array<string, mixed>>
     */
    public function signatories(): array
    {
        try {
            if (! Schema::hasTable('signatories')) {
                return [];
            }

            $today = Carbon::now('Asia/Jakarta')->startOfDay();

            return Signatory::query()->orderByDesc('starts_on')->orderByDesc('id')->get()
                ->map(function (Signatory $signatory) use ($today) {
                    $status = match (true) {
                        $signatory->starts_on->startOfDay()->gt($today) => 'Terjadwal',
                        $signatory->ends_on !== null && $signatory->ends_on->startOfDay()->lt($today) => 'Berakhir',
                        default => 'Aktif',
                    };

                    return $this->signatories->snapshot($signatory) + [
                        'status' => $status,
                        'has_signature' => ! empty($signatory->signature_path),
                        'has_stamp' => ! empty($signatory->stamp_path),
                        'period' => $signatory->starts_on->format('d-m-Y')
                            .($signatory->ends_on ? ' s.d. '.$signatory->ends_on->format('d-m-Y') : ' tanpa batas'),
                    ];
                })->all();
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Daftar logo kop per jenis dokumen (sertifikat, transkrip), urut tampil, dengan status
     * (Aktif/Terjadwal/Berakhir) menurut tanggal hari ini. Gagal aman: [] bila tabel belum ada.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function logos(): array
    {
        try {
            if (! Schema::hasTable('document_logos')) {
                return ['sertifikat' => [], 'transkrip' => []];
            }

            $today = Carbon::now('Asia/Jakarta')->startOfDay();
            $result = ['sertifikat' => [], 'transkrip' => []];

            foreach (array_keys($result) as $document) {
                $result[$document] = DocumentLogo::where('document', $document)->orderBy('sort')->get()
                    ->map(function (DocumentLogo $logo) use ($today) {
                        $status = match (true) {
                            $logo->starts_on !== null && $logo->starts_on->startOfDay()->gt($today) => 'Terjadwal',
                            $logo->ends_on !== null && $logo->ends_on->startOfDay()->lt($today) => 'Berakhir',
                            default => 'Aktif',
                        };

                        return [
                            'id' => $logo->id,
                            'document' => $logo->document,
                            'source' => $logo->source,
                            'url' => $logo->url(),
                            'alt' => $logo->alt,
                            'height_px' => $logo->height_px,
                            'separator_before' => (bool) $logo->separator_before,
                            'visible' => (bool) $logo->visible,
                            'starts_on' => $logo->starts_on?->format('Y-m-d'),
                            'ends_on' => $logo->ends_on?->format('Y-m-d'),
                            'status' => $logo->visible ? $status : 'Disembunyikan',
                        ];
                    })->all();
            }

            return $result;
        } catch (\Throwable) {
            return ['sertifikat' => [], 'transkrip' => []];
        }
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
