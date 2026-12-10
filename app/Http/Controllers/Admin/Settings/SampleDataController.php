<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Services\Accounts\SampleDataCleaner;
use App\Services\Settings\SettingsPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengaturan Sistem > Keamanan > Bersihkan data contoh. Tiga langkah: pilih akun, lihat dampak,
 * ketik kalimat konfirmasi. Hanya Super Admin (lihat routes/settings-security.php).
 */
final class SampleDataController extends Controller
{
    public function __construct(
        private readonly SampleDataCleaner $cleaner,
        private readonly SettingsPage $page,
    ) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $users = $this->cleaner->candidates($request->user(), $filters)
            ->with(['university:id,name', 'studentProfile:id,user_id,nim'])
            ->withCount('applications')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(50)
            ->withQueryString();

        return view('admin.system-settings.sample-data.index', [
            'nav' => $this->page->navigation(),
            'users' => $users,
            'filters' => $filters,
            'roleLabels' => SampleDataCleaner::ROLE_LABELS,
            'universities' => University::orderBy('name')->get(['id', 'name']),
            'totalCandidates' => $this->cleaner->candidates($request->user())->count(),
        ]);
    }

    public function preview(Request $request): View|RedirectResponse
    {
        $users = $this->selected($request);

        if ($users->isEmpty()) {
            return redirect()->route('admin.system_settings.sample_data.index', $this->filters($request))
                ->with('error', 'Pilih minimal satu akun contoh yang akan dihapus.');
        }

        return view('admin.system-settings.sample-data.preview', [
            'nav' => $this->page->navigation(),
            'users' => $users,
            'impact' => $this->cleaner->impact($users),
            'roleLabels' => SampleDataCleaner::ROLE_LABELS,
            'phrase' => SampleDataCleaner::CONFIRM_PHRASE,
        ]);
    }

    public function destroy(Request $request): View|RedirectResponse
    {
        $users = $this->selected($request);
        if ($users->isEmpty()) {
            return redirect()->route('admin.system_settings.sample_data.index')
                ->with('error', 'Tidak ada akun contoh yang dapat dihapus.');
        }

        // Kalimat konfirmasi salah: tampilkan lagi halaman periksa (bukan redirect ke URL POST).
        if (trim((string) $request->input('konfirmasi')) !== SampleDataCleaner::CONFIRM_PHRASE) {
            return view('admin.system-settings.sample-data.preview', [
                'nav' => $this->page->navigation(),
                'users' => $users,
                'impact' => $this->cleaner->impact($users),
                'roleLabels' => SampleDataCleaner::ROLE_LABELS,
                'phrase' => SampleDataCleaner::CONFIRM_PHRASE,
                'phraseError' => 'Kalimat konfirmasi tidak sesuai. Ketik persis: '.SampleDataCleaner::CONFIRM_PHRASE,
            ]);
        }

        try {
            $result = $this->cleaner->purge($users, $request->user());
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.system_settings.sample_data.index')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.system_settings.sample_data.index')->with('success', sprintf(
            '%d akun contoh beserta datanya dihapus. Cadangan sebelum penghapusan tersimpan sebagai %s (Pengaturan Sistem > Keamanan > Cadangan database).',
            $result['deleted'],
            $result['backup'],
        ));
    }

    /**
     * Akun terpilih: daftar id, atau semua hasil saringan bila "pilih semua hasil" dicentang.
     */
    private function selected(Request $request)
    {
        $request->validate([
            'ids' => ['array'],
            'ids.*' => ['integer'],
            'semua' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('semua')) {
            return $this->cleaner->candidates($request->user(), $this->filters($request))->orderBy('name')->get();
        }

        return $this->cleaner->eligible($request->user(), (array) $request->input('ids', []));
    }

    /** @return array{peran: ?string, kampus: ?int, cari: ?string} */
    private function filters(Request $request): array
    {
        $role = $request->input('peran');

        return [
            'peran' => array_key_exists((string) $role, SampleDataCleaner::ROLE_GROUPS) ? $role : null,
            'kampus' => $request->filled('kampus') ? (int) $request->input('kampus') : null,
            'cari' => filled($request->input('cari')) ? mb_substr(trim((string) $request->input('cari')), 0, 100) : null,
        ];
    }
}
