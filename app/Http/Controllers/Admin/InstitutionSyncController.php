<?php

namespace App\Http\Controllers\Admin;

use App\Console\Commands\SyncExternalInstitutions;
use App\Exceptions\SyncAlreadyRunning;
use App\Http\Controllers\Controller;
use App\Jobs\RunInstitutionSyncStep;
use App\Models\AuditLog;
use App\Models\InstitutionChangeProposal;
use App\Models\InstitutionSyncRun;
use App\Services\Directory\CollegeDirectoryClient;
use App\Services\Directory\SchoolDirectoryClient;
use App\Services\Institutions\ChangeProposalService;
use App\Services\Institutions\InstitutionSyncService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Sinkron direktori sekolah/kampus dan keputusan atas usul perubahannya. Khusus Super Administrator. */
class InstitutionSyncController extends Controller
{
    private const DENIED = 'Hanya Super Administrator yang dapat memperbarui data sekolah/kampus.';

    /** Proses yang masih menunggu selama ini berarti pekerja antrean tidak berjalan. */
    private const QUEUE_WAIT_SECONDS = 60;

    private const KINDS = [
        InstitutionChangeProposal::KIND_NAME => 'Perubahan nama',
        InstitutionChangeProposal::KIND_ADDRESS => 'Perubahan alamat',
        InstitutionChangeProposal::KIND_NEW_COLLEGE => 'Kampus baru',
    ];

    /** Batas usul per klik "putuskan semua"; ±500 kampus baru selesai dalam beberapa detik. */
    private const BULK_LIMIT = 500;

    public function start(Request $request, InstitutionSyncService $sync, SchoolDirectoryClient $directory, CollegeDirectoryClient $colleges): RedirectResponse
    {
        $this->ensureSuperAdmin(self::DENIED);

        $kind = $request->validate(['kind' => 'sometimes|in:school,college'])['kind'] ?? 'school';
        if (! ($kind === 'college' ? $colleges : $directory)->enabled()) {
            return back()->with('error', 'Direktori yang dipilih sedang dinonaktifkan atau alamat sumber belum dikonfigurasi.');
        }

        try {
            $run = $sync->start('manual', auth()->id(), kind: $kind);
        } catch (SyncAlreadyRunning $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record('INSTITUTION_SYNC_START', 'InstitutionSyncRun', $run->id);
        $first = $sync->firstStep($run);
        RunInstitutionSyncStep::dispatch($run->id, $first['step'], $first['page']);

        return back()->with('success', 'Sinkron dimulai. Progresnya tampil di panel data sekolah dan kampus.');
    }

    public function status(Request $request): JsonResponse
    {
        $this->ensureSuperAdmin(self::DENIED);

        $kind = $request->validate(['kind' => 'sometimes|in:school,college'])['kind'] ?? 'school';
        $run = InstitutionSyncRun::where('kind', $kind)->latest('id')->first();

        return response()->json([
            'run' => $run ? [
                'status' => $run->status,
                'trigger' => $run->trigger,
                'step' => $run->current_step,
                'page' => $run->current_page,
                'last_page' => $run->last_page,
                'created' => $run->created_count,
                'updated' => $run->updated_count,
                'proposed' => $run->proposed_count,
                'skipped' => $run->skipped_count,
                'message' => $run->message,
                'finished_at' => $run->finished_at?->format('d/m/Y H:i'),
            ] : null,
            'active' => (bool) $run?->isActive(),
            'stalled' => (bool) $run?->isStalled(),
            'queue_waiting' => $run?->status === 'queued' && $run->created_at->lt(now()->subSeconds(self::QUEUE_WAIT_SECONDS)),
            'last_full_sync' => SyncExternalInstitutions::lastFullSync($kind)?->format('d/m/Y H:i'),
            'pending_proposals' => InstitutionChangeProposal::where('status', 'pending')
                ->where('kind', $kind === 'college' ? '=' : '!=', InstitutionChangeProposal::KIND_NEW_COLLEGE)
                ->count(),
        ]);
    }

    public function proposals(Request $request): View
    {
        $this->ensureSuperAdmin(self::DENIED);

        $kinds = self::KINDS;
        $filters = $this->proposalFilters($request);
        $kind = $filters['kind'];

        $matching = $this->filteredPending($filters);
        $matchingCount = (clone $matching)->count();
        $proposals = $matching->with('university')
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString();

        // Provinsi diambil dari usul kampus baru yang masih menunggu (data PDDikti), bukan daftar tetap.
        $provinces = InstitutionChangeProposal::where('status', 'pending')
            ->where('kind', InstitutionChangeProposal::KIND_NEW_COLLEGE)
            ->pluck('payload')
            ->map(fn ($payload) => trim((string) ($payload['province'] ?? '')))
            // Provinsi yang sedang dipilih tetap tampil walau usulnya sudah habis diputuskan.
            ->push($filters['province'])
            ->filter()->unique()->sort()->values();

        // NPSN sekolah yang dihapus/digabung: tidak diimpor ulang oleh sinkron sampai dipulihkan.
        $excludedCodes = DB::table('excluded_school_codes')->orderByDesc('created_at')->orderBy('code')->get();

        return view('admin.universities.proposals', compact('proposals', 'kinds', 'kind', 'filters', 'matchingCount', 'provinces', 'excludedCodes'));
    }

    /** Izinkan lagi sinkron mengimpor sekolah dengan NPSN ini (mis. terhapus atau tergabung tidak sengaja). */
    public function restoreExcluded(string $code): RedirectResponse
    {
        $this->ensureSuperAdmin(self::DENIED);

        $row = DB::table('excluded_school_codes')->where('code', $code)->first();
        abort_if($row === null, 404);

        DB::transaction(function () use ($row) {
            DB::table('excluded_school_codes')->where('code', $row->code)->delete();
            AuditLog::record('INSTITUTION_EXCLUDED_CODE_RESTORE', 'University', null, ['code' => $row->code, 'name' => $row->name]);
        });

        return back()->with('success', "NPSN {$row->code} dipulihkan. Sekolah ini akan ikut lagi pada sinkron berikutnya.");
    }

    /**
     * Putuskan sekaligus semua usul yang cocok dengan saringan (maks. BULK_LIMIT per klik agar permintaan tidak
     * kehabisan waktu). Usul perubahan nama tidak pernah diterima massal: NPSN lama bisa keliru.
     */
    public function decideFiltered(Request $request, ChangeProposalService $proposals): RedirectResponse
    {
        $this->ensureSuperAdmin(self::DENIED);

        $decision = $request->validate(['decision' => ['required', 'in:accept,reject']])['decision'];
        $filters = $this->proposalFilters($request);
        $accepted = $decision === 'accept';

        if ($accepted && $filters['kind'] === InstitutionChangeProposal::KIND_NAME) {
            return back()->with('error', 'Usul perubahan nama harus diperiksa dan diterima satu per satu.');
        }

        $query = $this->filteredPending($filters)
            ->when($accepted, fn ($q) => $q->where('kind', '!=', InstitutionChangeProposal::KIND_NAME));
        $ids = (clone $query)->orderBy('id')->limit(self::BULK_LIMIT)->pluck('id')->all();
        if ($ids === []) {
            return back()->with('error', 'Tidak ada usul yang cocok dengan saringan.');
        }

        $count = 0;
        foreach (array_chunk($ids, 100) as $chunk) {
            $count += $proposals->decide($chunk, $decision, (int) auth()->id());
        }
        $remaining = $query->count();

        AuditLog::record($accepted ? 'INSTITUTION_PROPOSAL_ACCEPT' : 'INSTITUTION_PROPOSAL_REJECT', 'InstitutionChangeProposal', null, [
            'filters' => array_filter($filters),
            'bulk' => true,
            'count' => $count,
        ]);

        return back()->with('success', "{$count} usul ".($accepted ? 'diterima.' : 'ditolak.')
            .($remaining > 0 ? " Masih ada {$remaining} usul yang cocok; klik lagi untuk melanjutkan." : ''));
    }

    /** @return array{kind: ?string, q: string, province: string} */
    private function proposalFilters(Request $request): array
    {
        $kind = (string) $request->input('kind');

        return [
            'kind' => array_key_exists($kind, self::KINDS) ? $kind : null,
            'q' => mb_substr(trim((string) $request->input('q')), 0, 100),
            'province' => mb_substr(trim((string) $request->input('province')), 0, 100),
        ];
    }

    /** @param  array{kind: ?string, q: string, province: string}  $filters */
    private function filteredPending(array $filters): Builder
    {
        $like = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $escaped = addcslashes($filters['q'], '%_\\');

        return InstitutionChangeProposal::query()
            ->where('status', 'pending')
            ->when($filters['kind'], fn ($q, $kind) => $q->where('kind', $kind))
            ->when($filters['q'] !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('proposed_value', $like, "%{$escaped}%")
                ->orWhereHas('university', fn ($u) => $u->where('name', $like, "%{$escaped}%")->orWhere('code', $like, "{$escaped}%"))))
            ->when($filters['province'] !== '', fn ($q) => $q
                ->where('kind', InstitutionChangeProposal::KIND_NEW_COLLEGE)
                ->where('payload->province', $filters['province']));
    }

    public function decide(Request $request, ChangeProposalService $proposals): RedirectResponse
    {
        $this->ensureSuperAdmin(self::DENIED);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'max:200'],
            'ids.*' => ['integer'],
            'decision' => ['required', 'in:accept,reject'],
        ], ['ids.required' => 'Pilih minimal satu usul.']);

        $count = $proposals->decide($validated['ids'], $validated['decision'], (int) auth()->id());
        $accepted = $validated['decision'] === 'accept';

        AuditLog::record($accepted ? 'INSTITUTION_PROPOSAL_ACCEPT' : 'INSTITUTION_PROPOSAL_REJECT', 'InstitutionChangeProposal', null, [
            'ids' => array_map('intval', $validated['ids']),
            'count' => $count,
        ]);

        return back()->with('success', "{$count} usul ".($accepted ? 'diterima.' : 'ditolak.'));
    }
}
