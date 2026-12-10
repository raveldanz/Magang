<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Console\Commands\SyncExternalInstitutions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\ReviewSettingsRequest;
use App\Http\Requests\Admin\Settings\StoreSettingsRequest;
use App\Models\InstitutionSyncRun;
use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Accounts\SampleDataCleaner;
use App\Services\Security\DatabaseBackups;
use App\Services\Security\PersonalFileRetention;
use App\Services\Settings\SettingsPage;
use App\Settings\SettingRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SystemSettingsController extends Controller
{
    public function __construct(private readonly SettingsPage $page, private readonly SettingRegistry $registry) {}

    public function index(): View
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        return view('admin.system-settings.ringkasan', $this->base() + ['summary' => $this->page->summary()]);
    }

    public function show(string $category, ?string $section = null): View
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        $data = $this->page->category($category, $section);
        abort_if($data === null, 404);

        return view('admin.system-settings.category', $this->base() + [
            'category' => $data,
            'lastSyncRuns' => $category === 'data-institusi' ? InstitutionSyncRun::lastFinishedBySource() : [],
            'lastFullSync' => $category === 'data-institusi' ? [
                'school' => SyncExternalInstitutions::lastFullSync('school'),
                'college' => SyncExternalInstitutions::lastFullSync('college'),
            ] : [],
            'signatories' => $category === 'dokumen' ? $this->page->signatories() : [],
            'logos' => $category === 'dokumen' ? $this->page->logos() : [],
            'securityTools' => $category === 'keamanan' ? $this->securityTools() : null,
        ]);
    }

    public function history(Request $request): View
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        $kategori = $request->query('kategori');
        $valid = collect($this->registry->categories())->pluck('slug')->contains($kategori);

        return view('admin.system-settings.history', $this->base() + [
            'history' => $this->page->history($valid ? $kategori : null),
            'kategori' => $valid ? $kategori : null,
        ]);
    }

    public function review(ReviewSettingsRequest $request): View|RedirectResponse
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        $rows = $this->page->diff($request->input('settings', []), $this->page->normalize($request->input('expected', [])));

        if ($rows === []) {
            return $this->backToCategory($request->input('kategori'), $request->input('bagian'))
                ->with('success', 'Tidak ada perubahan untuk disimpan.');
        }

        return view('admin.system-settings.review', $this->base() + [
            'rows' => $rows,
            'ignored' => [],
            'kategori' => $request->input('kategori'),
            'bagian' => $request->input('bagian'),
            'minDate' => now('Asia/Jakarta')->addDay()->format('Y-m-d'),
        ]);
    }

    public function store(StoreSettingsRequest $request): View|RedirectResponse
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        try {
            $result = $this->page->store(
                $request->input('settings', []),
                $request->input('expected', []),
                $request->user(),
                $request->input('berlaku') === 'tanggal' ? $request->input('tanggal') : null,
                $request->input('catatan'),
                $request->input('pejabat', []),
            );
        } catch (ValidationException $e) {
            return $this->backToCategory($request->input('kategori'), $request->input('bagian'))
                ->withErrors($e->errors());
        }

        $message = $result['scheduled']
            ? sprintf('%d perubahan dijadwalkan mulai %s.', $result['count'], $result['date'])
            : sprintf('%d perubahan pengaturan disimpan.', $result['count']);

        return $this->backToCategory($request->input('kategori'), $request->input('bagian'))
            ->with('success', $message);
    }

    public function revert(Request $request, SystemSettingRevision $revision): View|RedirectResponse
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        try {
            $this->page->revert($revision, $request->user());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Perubahan dikembalikan.');
    }

    public function cancel(Request $request, SystemSettingRevision $revision): View|RedirectResponse
    {
        if (! $this->page->available()) {
            return $this->unavailable();
        }

        $done = $this->page->cancel($revision, $request->user());

        return $done
            ? back()->with('success', 'Perubahan terjadwal dibatalkan.')
            : back()->withErrors(['revision' => 'Perubahan ini sudah tidak dapat dibatalkan.']);
    }

    /**
     * @return array<string, mixed>
     */
    /**
     * Data panel pembersihan berkas pribadi dan cadangan database di kategori Keamanan.
     *
     * @return array<string, mixed>
     */
    private function securityTools(): array
    {
        $retention = app(PersonalFileRetention::class);
        $cutoff = $retention->cutoff();
        $backups = app(DatabaseBackups::class);

        return [
            'retentionEnabled' => $retention->enabled(),
            'retentionYears' => $retention->years(),
            'retentionCutoff' => $cutoff,
            'retentionSummary' => $retention->summary($cutoff),
            'retentionPreview' => $retention->preview($cutoff),
            'backupsEnabled' => $backups->enabled(),
            'backups' => array_slice($backups->all(), 0, 30),
            'protectedCount' => User::where('is_protected', true)->count(),
            'sampleCandidateCount' => app(SampleDataCleaner::class)->candidates(auth()->user())->count(),
        ];
    }

    private function base(): array
    {
        return ['nav' => $this->page->navigation()];
    }

    private function unavailable(): View
    {
        return view('admin.system-settings.unavailable');
    }

    private function backToCategory(?string $kategori, ?string $bagian): RedirectResponse
    {
        $valid = collect($this->registry->categories())->pluck('slug')->contains($kategori);

        return $valid
            ? redirect()->route('admin.system_settings.show', array_filter(['category' => $kategori, 'section' => $bagian]))
            : redirect()->route('admin.system_settings.index');
    }
}
