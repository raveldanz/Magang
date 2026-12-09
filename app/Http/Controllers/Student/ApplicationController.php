<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\InternshipGroup;
use App\Models\Unit;
use App\Models\User;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\PrivateDocumentStorage;
use App\Support\ApplicationAdmission;
use App\Support\InternshipPeriod;
use App\Support\ParticipantDocumentPolicy;
use App\Support\RegistrationWindow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    private const UNIT_CLOSED = 'Bidang ini sedang ditutup untuk pengajuan baru.';

    // Menampilkan halaman form pengajuan magang
    public function create()
    {
        $units = Unit::with('agencyProfile')->where('accepting_applications', true)
            ->withCount([
                'applications as occupied_count_db' => function ($query) {
                    $query->occupyingQuota();
                },
            ])->get();
        $groupedUnits = $units->groupBy(function ($unit) {
            return $unit->agencyProfile->agency_name ?? 'Pemerintah Kota Surabaya';
        });

        $user = Auth::user();

        // 1. Cek apakah mahasiswa sudah punya profil
        if (! $user->studentProfile) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi profil Anda terlebih dahulu sebelum mengajukan magang.');
        }

        // 2. Cek apakah ada pengajuan yang sedang berjalan atau aktif (pending, waiting_approval, accepted, active, completed)
        $activeApplication = Application::with(['unit.agencyProfile', 'placement', 'group.leader', 'group.applications.user.studentProfile'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'waiting_approval', 'accepted', 'active', 'completed'])
            ->latest()
            ->first();

        if ($activeApplication) {
            $activeApplication->autoActivateIfStarted();
            $activeApplication->refresh();
        }

        // 2b. Cek apakah mahasiswa sedang tergabung dalam kelompok berstatus draft
        $draftGroup = InternshipGroup::with(['leader.studentProfile', 'unit.agencyProfile', 'applications.user.studentProfile'])
            ->where('status', 'draft')
            ->whereHas('applications', fn ($q) => $q->where('user_id', $user->id))
            ->first();

        // 3. Ambil seluruh riwayat pengajuan mahasiswa
        $applicationHistory = Application::with(['documents', 'unit.agencyProfile', 'group.leader', 'group.applications.user.studentProfile'])
            ->where('user_id', $user->id)
            ->latest()->orderByDesc('id')
            ->get();

        // 3b. Cek apakah pengajuan terakhir mahasiswa adalah anggota kelompok yang ditolak (perlu perbaikan berkas untuk kembali ke kelompoknya)
        $latestApp = $applicationHistory->first();
        $rejectedGroupApplication = (! $activeApplication && ! $draftGroup && $latestApp && $latestApp->statusValue() === 'rejected' && $latestApp->group_id && $latestApp->group)
            ? $latestApp
            : null;

        $agencies = AgencyProfile::orderBy('agency_name')->get();
        $defaultAgency = $agencies->first();
        $applicationClosure = $this->newApplicationClosure($user);
        $applicationsOpen = $applicationClosure === null;
        $groupSubmissionIssue = $draftGroup ? $this->groupSubmissionIssue($draftGroup) : null;

        $documentProfile = $draftGroup?->leader?->studentProfile ?? $rejectedGroupApplication?->group?->leader?->studentProfile ?? $user->studentProfile;
        $documentPolicy = new ParticipantDocumentPolicy($documentProfile->isSchoolStudent());

        $period = new InternshipPeriod;

        return view('student.application.create', compact('units', 'groupedUnits', 'agencies', 'activeApplication', 'draftGroup', 'applicationHistory', 'rejectedGroupApplication', 'applicationsOpen', 'applicationClosure', 'groupSubmissionIssue', 'documentPolicy', 'period'));
    }

    // Menyimpan data pengajuan magang & upload dokumen
    public function store(Request $request)
    {
        $user = Auth::user();

        $closure = $this->newApplicationClosure($user);
        if ($request->has('revision_id') || $closure !== null) {
            $revision = Application::where('user_id', $user->id)->latest()->orderByDesc('id')->first();
            if (! $revision || $revision->statusValue() !== 'rejected' || $revision->group_id
                || $request->integer('revision_id') !== $revision->id) {
                return redirect()->route('student.application.create')->with('error', $closure ?? 'Pengajuan yang akan diperbaiki tidak ditemukan.');
            }

            $request->merge([
                'unit_id' => $revision->unit_id,
                'start_date' => $revision->start_date,
                'end_date' => $revision->end_date,
            ]);
        }

        // 1. Cek kelengkapan profil mahasiswa
        if (! $user->studentProfile) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi profil Anda terlebih dahulu sebelum mengajukan magang.');
        }

        // 2. Cegah pengajuan ganda jika sudah ada pengajuan aktif / diterima / selesai
        $existingActive = Application::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'waiting_approval', 'accepted', 'active', 'completed'])
            ->first();

        if ($existingActive) {
            $existingStatusVal = $existingActive->status instanceof \BackedEnum ? $existingActive->status->value : (string) $existingActive->status;
            $msg = match ($existingStatusVal) {
                'pending', 'waiting_approval' => 'Anda masih memiliki berkas pengajuan magang yang sedang diproses. Mohon tunggu proses verifikasi admin dinas.',
                'accepted', 'active' => 'Akses ditolak: Anda sudah memiliki penempatan magang aktif yang sedang berjalan.',
                'completed' => 'Anda telah menyelesaikan program magang pada instansi sebelumnya.',
                default => 'Anda sudah memiliki pengajuan magang aktif.'
            };

            return redirect()->route('student.application.create')->with('error', $msg);
        }

        if (! $user->studentProfile->hasCompletePersonalDocuments()) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi berkas pribadi yang diwajibkan pada menu Profil Saya terlebih dahulu.');
        }

        $policy = new ParticipantDocumentPolicy($user->studentProfile->isSchoolStudent());
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            ...(new InternshipPeriod)->rules($request->input('start_date'), revision: isset($revision)),
            ...$this->campusDocumentRules($policy),
        ], [
            'start_date.required' => 'Tanggal mulai magang wajib diisi.',
            'start_date.date' => 'Tanggal mulai magang tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai magang tidak boleh sebelum hari ini.',
            'end_date.required' => 'Tanggal selesai magang wajib diisi.',
            'proposal_kampus.required' => 'Proposal Kampus wajib diunggah.',
            'surat_pengantar.required' => 'Surat Pengantar dari kampus/sekolah wajib diunggah.',
        ]);

        // Cek Sisa Kuota Instansi yang Dipilih
        $unit = Unit::findOrFail($request->unit_id);
        if ($unit->remaining_quota <= 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unit_id' => 'Kuota untuk Bidang ini sudah penuh. Silakan pilih Bidang Dispusip lain.']);
        }

        $application = $this->withCampusUploads($request, function (array $paths) use ($request, $user) {
            User::whereKey($user->id)->lockForUpdate()->first();
            if (! $request->has('revision_id')) {
                $this->ensureUnitAcceptsApplications((int) $request->unit_id);
            }

            $alreadyActive = Application::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'waiting_approval', 'accepted', 'active', 'completed'])
                ->exists();
            if ($alreadyActive) {
                return false;
            }

            return $this->createApplicationRecords($request, $paths, $user);
        });

        if (! $application) {
            return redirect()->route('student.application.create')
                ->with('error', 'Anda masih memiliki berkas pengajuan magang yang sedang diproses. Mohon tunggu proses verifikasi admin dinas.');
        }

        return redirect()->back()->with('success', 'Pengajuan magang dan dokumen persyaratan berhasil dikirim!');
    }

    private function newApplicationClosure(User $user): ?string
    {
        if (! RegistrationWindow::isOpen('pengajuan')) {
            return 'Periode pengajuan magang baru sedang ditutup.';
        }

        $profile = $user->studentProfile;
        if ($profile && ! ApplicationAdmission::allowsTrack($profile->isSchoolStudent())) {
            $track = $profile->isSchoolStudent() ? 'siswa' : 'mahasiswa';

            return "Pengajuan baru untuk jalur {$track} sedang ditutup.";
        }

        return null;
    }

    private function groupSubmissionIssue(InternshipGroup $group): ?string
    {
        if (! $group->unit->accepting_applications) {
            return self::UNIT_CLOSED;
        }

        if ($group->applications->count() > ApplicationAdmission::maxGroupMembers()) {
            return 'Jumlah anggota melebihi batas kelompok saat ini. Kurangi anggota sebelum mengirim pengajuan.';
        }

        foreach ($group->applications as $application) {
            $profile = $application->user?->studentProfile;
            if ($profile && ! ApplicationAdmission::allowsTrack($profile->isSchoolStudent())) {
                return "Jalur peserta untuk {$application->user->name} sedang ditutup. Kelompok belum dapat diajukan.";
            }
        }

        return (new InternshipPeriod)->draftIssue($group->start_date, $group->end_date);
    }

    private function createApplicationRecords(Request $request, array $paths, User $user): Application
    {
        $cvPath = $user->studentProfile->cv_path;
        $idCardPath = $user->studentProfile->id_card_path;
        $application = Application::create([
            'user_id' => Auth::id(),
            'unit_id' => $request->unit_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'proposal_letter_path' => $paths['surat_pengantar'] ?? null,
            'cv_path' => $cvPath,
            'id_card_path' => $idCardPath,
            'status' => 'pending',
            'letter_token' => Str::random(32),
        ]);

        $this->saveDocuments($application, $paths);

        return $application;
    }

    // Download / Print Surat Penerimaan Magang untuk Mahasiswa
    public function downloadLetter($id)
    {
        $application = Application::with(['user.studentProfile', 'unit.agencyProfile', 'placement.pembimbing', 'group.applications.user.studentProfile'])
            ->where('user_id', Auth::id())
            ->whereIn('status', ['accepted', 'active', 'completed'])
            ->findOrFail($id);

        $doc = app(DocumentSettingsResolver::class)->forLetter($application);

        return view('letters.acceptance', compact('application', 'doc'));
    }

    // Membuat kelompok baru (Ketua)
    public function createGroup(Request $request)
    {
        $user = Auth::user();
        if (($closure = $this->newApplicationClosure($user)) !== null) {
            return redirect()->route('student.application.create')->with('error', $closure);
        }

        if (! $user->studentProfile) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi profil Anda terlebih dahulu sebelum membuat kelompok.');
        }

        if (! $user->studentProfile->hasCompletePersonalDocuments()) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi berkas pribadi yang diwajibkan pada menu Profil Saya terlebih dahulu sebelum membuat kelompok.');
        }

        $hasActive = Application::where('user_id', $user->id)
            ->whereIn('status', ['draft', 'pending', 'waiting_approval', 'accepted', 'active', 'completed'])
            ->exists();
        if ($hasActive) {
            return redirect()->back()->with('error', 'Anda sudah memiliki pengajuan magang aktif atau sedang berada dalam kelompok.');
        }

        $request->validate([
            'unit_id' => 'required|exists:units,id',
            ...(new InternshipPeriod)->rules($request->input('start_date')),
            'name' => 'nullable|string|max:100',
        ], ['start_date.after_or_equal' => 'Tanggal mulai magang tidak boleh sebelum hari ini.']);

        $unit = Unit::findOrFail($request->unit_id);
        if ($unit->remaining_quota <= 0) {
            return redirect()->back()->with('error', 'Kuota untuk Bidang ini sudah penuh.');
        }

        DB::transaction(function () use ($user, $request) {
            $this->ensureUnitAcceptsApplications((int) $request->unit_id);
            $group = InternshipGroup::create([
                'code' => InternshipGroup::generateUniqueCode(),
                'name' => $request->name ?: ('Kelompok '.$user->name),
                'leader_user_id' => $user->id,
                'unit_id' => $request->unit_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'draft',
                'letter_token' => Str::random(32),
            ]);

            Application::create([
                'user_id' => $user->id,
                'unit_id' => $request->unit_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'group_id' => $group->id,
                'role_in_group' => 'leader',
                'status' => 'draft',
                'cv_path' => $user->studentProfile->cv_path,
                'id_card_path' => $user->studentProfile->id_card_path,
                'letter_token' => Str::random(32),
            ]);
        });

        return redirect()->route('student.application.create')
            ->with('success', 'Kelompok magang berhasil dibuat! Bagikan Kode Gabung kepada rekan satu kampus/sekolah Anda.');
    }

    // Gabung kelompok menggunakan Kode Undangan (Anggota)
    public function joinGroup(Request $request)
    {
        $user = Auth::user();

        if (! $user->studentProfile) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi profil Anda terlebih dahulu sebelum bergabung ke kelompok.');
        }

        if (! $user->studentProfile->hasCompletePersonalDocuments()) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi berkas pribadi yang diwajibkan pada menu Profil Saya terlebih dahulu sebelum bergabung ke kelompok.');
        }

        $hasActive = Application::where('user_id', $user->id)
            ->whereIn('status', ['draft', 'pending', 'waiting_approval', 'accepted', 'active', 'completed'])
            ->exists();
        if ($hasActive) {
            return redirect()->back()->with('error', 'Anda sudah memiliki pengajuan magang aktif atau sedang berada dalam kelompok.');
        }

        $request->validate([
            'group_code' => 'required|string|max:20',
        ]);

        $code = strtoupper(trim($request->group_code));
        $group = InternshipGroup::with(['leader.studentProfile', 'unit'])->where('code', $code)->where('status', 'draft')->first();

        if (! $group) {
            $existingGroup = InternshipGroup::with(['leader.studentProfile', 'unit'])->where('code', $code)->first();
            if ($existingGroup) {
                $rejectedMemberApp = Application::where('group_id', $existingGroup->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'rejected')
                    ->latest()
                    ->first();
                if ($rejectedMemberApp) {
                    return $this->resubmitToExistingGroup($request, $rejectedMemberApp, $existingGroup);
                }
            }

            return redirect()->back()->with('error', 'Kode kelompok tidak valid atau pendaftaran kelompok tersebut sudah dikirim/ditutup.');
        }

        if (($closure = $this->newApplicationClosure($user)) !== null) {
            return redirect()->route('student.application.create')->with('error', $closure);
        }

        // Validasi kesamaan kampus
        $leaderUnivId = $group->leader?->university_id;
        $userUnivId = $user->university_id;
        if ($leaderUnivId && $userUnivId && $leaderUnivId !== $userUnivId) {
            return redirect()->back()->with('error', 'Anda tidak dapat bergabung karena kelompok ini dikhususkan untuk peserta magang dari '.($group->leader->university ?? 'kampus lain').'.');
        }

        return DB::transaction(fn () => $this->addGroupMember($group, $user));
    }

    private function addGroupMember(InternshipGroup $group, User $user): RedirectResponse
    {
        $group = InternshipGroup::with('unit')->whereKey($group->id)->lockForUpdate()->first();
        if (! $group || $group->status !== 'draft') {
            return back()->with('error', 'Kode kelompok tidak valid atau pendaftaran kelompok tersebut sudah dikirim/ditutup.');
        }
        User::whereKey($user->id)->lockForUpdate()->firstOrFail();
        if (Application::where('user_id', $user->id)->whereIn('status', ['draft', 'pending', 'waiting_approval', 'accepted', 'active', 'completed'])->exists()) {
            return back()->with('error', 'Anda sudah memiliki pengajuan magang aktif atau sedang berada dalam kelompok.');
        }

        $this->ensureUnitAcceptsApplications($group->unit_id);
        $currentCount = $group->applications()->count();
        if ($currentCount >= ApplicationAdmission::maxGroupMembers()) {
            return redirect()->back()->with('error', 'Kelompok ini sudah penuh sehingga anggota baru tidak bisa ditambahkan.');
        }

        // Validasi sisa kuota bidang
        if ($currentCount >= $group->unit->remaining_quota) {
            return redirect()->back()->with('error', 'Sisa kuota Bidang Dispusip tidak mencukupi untuk menambah anggota baru.');
        }

        Application::create([
            'user_id' => $user->id,
            'unit_id' => $group->unit_id,
            'start_date' => $group->start_date,
            'end_date' => $group->end_date,
            'group_id' => $group->id,
            'role_in_group' => 'member',
            'status' => 'draft',
            'cv_path' => $user->studentProfile->cv_path,
            'id_card_path' => $user->studentProfile->id_card_path,
            'letter_token' => Str::random(32),
        ]);

        return redirect()->route('student.application.create')
            ->with('success', "Anda berhasil bergabung ke kelompok '{$group->name}'!");
    }

    // Anggota keluar dari kelompok (saat masih draft atau saat pengajuan kelompoknya berstatus ditolak/perlu perbaikan)
    public function leaveGroup(Request $request)
    {
        $user = Auth::user();
        $application = Application::where('user_id', $user->id)
            ->where('status', 'draft')
            ->where('role_in_group', 'member')
            ->first();

        if ($application) {
            if (! $this->removeDraftMember($application, $user)) {
                return back()->with('error', 'Kelompok sudah berubah. Muat ulang pengajuan Anda.');
            }

            return redirect()->route('student.application.create')
                ->with('success', 'Anda telah keluar dari kelompok magang.');
        }

        $rejectedGroupApp = Application::with('group')
            ->where('user_id', $user->id)
            ->where('status', 'rejected')
            ->whereNotNull('group_id')
            ->latest()
            ->first();

        if ($rejectedGroupApp) {
            DB::transaction(function () use ($rejectedGroupApp, $user) {
                $group = $rejectedGroupApp->group;
                if ($group && (int) $group->leader_user_id === (int) $user->id) {
                    $nextLeaderApp = Application::where('group_id', $group->id)
                        ->where('user_id', '!=', $user->id)
                        ->orderByRaw("CASE WHEN status IN ('accepted', 'active', 'waiting_approval', 'pending') THEN 0 ELSE 1 END")
                        ->first();

                    if ($nextLeaderApp) {
                        $group->update(['leader_user_id' => $nextLeaderApp->user_id]);
                        $nextLeaderApp->update(['role_in_group' => 'leader']);
                    }
                }

                $rejectedGroupApp->update([
                    'group_id' => null,
                    'role_in_group' => null,
                ]);
            });

            return redirect()->route('student.application.create')
                ->with('success', 'Anda telah keluar dari kelompok magang. Silakan pilih jalur pendaftaran baru di bawah ini.');
        }

        return redirect()->back()->with('error', 'Anda tidak terdaftar sebagai anggota kelompok yang dapat ditinggalkan.');
    }

    // Ketua mengeluarkan anggota dari kelompok (sebelum disubmit)
    public function removeMember(Request $request)
    {
        $user = Auth::user();
        $request->validate(['application_id' => 'required|exists:applications,id']);

        $memberApp = Application::findOrFail($request->application_id);
        if (! $this->removeDraftMember($memberApp, $user, asLeader: true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak untuk mengeluarkan anggota ini.');
        }

        return redirect()->route('student.application.create')
            ->with('success', 'Anggota berhasil dikeluarkan dari kelompok.');
    }

    private function removeDraftMember(Application $application, User $actor, bool $asLeader = false): bool
    {
        return DB::transaction(function () use ($application, $actor, $asLeader) {
            $group = InternshipGroup::whereKey($application->group_id)->where('status', 'draft')->lockForUpdate()->first();
            if (! $group || ($asLeader && (int) $group->leader_user_id !== (int) $actor->id)) {
                return false;
            }

            $member = $group->applications()->whereKey($application->id)->where('status', 'draft')->where('role_in_group', 'member')->first();
            if (! $member || (! $asLeader && (int) $member->user_id !== (int) $actor->id)) {
                return false;
            }

            return (bool) $member->delete();
        });
    }

    // Ketua membatalkan kelompok draft
    public function cancelGroup(Request $request)
    {
        $user = Auth::user();
        $cancelled = DB::transaction(function () use ($user) {
            $group = InternshipGroup::where('leader_user_id', $user->id)->where('status', 'draft')->lockForUpdate()->first();
            if (! $group) {
                return false;
            }
            Application::where('group_id', $group->id)->delete();

            return $group->delete();
        });
        if (! $cancelled) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');
        }

        return redirect()->route('student.application.create')
            ->with('success', 'Kelompok magang telah dibatalkan.');
    }

    // Ketua mengirim pengajuan kelompok ke Admin
    public function submitGroup(Request $request)
    {
        $user = Auth::user();
        if (($closure = $this->newApplicationClosure($user)) !== null) {
            return redirect()->route('student.application.create')->with('error', $closure);
        }

        $group = InternshipGroup::with(['applications.user.studentProfile', 'unit'])->where('leader_user_id', $user->id)
            ->where('status', 'draft')
            ->first();

        if (! $group) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan atau sudah diajukan.');
        }

        if ($group->applications->count() < 2) {
            return redirect()->back()->with('error', 'Kelompok magang minimal memiliki 2 anggota (Ketua + 1 Anggota). Jika mendaftar sendiri, gunakan formulir Pendaftaran Individu.');
        }
        if (($issue = $this->groupSubmissionIssue($group)) !== null) {
            throw ValidationException::withMessages(['anggota' => $issue]);
        }

        $policy = new ParticipantDocumentPolicy($user->studentProfile?->isSchoolStudent() ?? false);
        $request->validate($this->campusDocumentRules($policy), [
            'proposal_kampus.required' => 'Proposal Kampus wajib diunggah.',
            'surat_pengantar.required' => 'Surat Pengantar magang kelompok wajib diunggah.',
        ]);

        if ($group->unit->remaining_quota < $group->applications->count()) {
            return redirect()->back()->with('error', 'Sisa kuota Bidang Dispusip tidak mencukupi untuk jumlah anggota kelompok ini.');
        }

        $this->withCampusUploads($request, function (array $paths) use ($group) {
            $lockedGroup = InternshipGroup::whereKey($group->id)->lockForUpdate()->firstOrFail();
            if ($lockedGroup->status !== 'draft') {
                throw ValidationException::withMessages(['surat_pengantar' => 'Kelompok sudah diajukan.']);
            }
            $this->ensureUnitAcceptsApplications($lockedGroup->unit_id);
            $group = $lockedGroup->load(['applications.user.studentProfile', 'unit']);
            if (($closure = $this->groupSubmissionIssue($group)) !== null) {
                throw ValidationException::withMessages(['anggota' => $closure]);
            }
            if ($group->applications->count() < 2 || $group->unit->effective_max_group_members < $group->applications->count()) {
                throw ValidationException::withMessages(['surat_pengantar' => 'Keanggotaan kelompok atau kuota bidang telah berubah. Periksa kembali sebelum mengirim.']);
            }
            $group->update([
                'status' => 'pending',
                'proposal_letter_path' => $paths['surat_pengantar'] ?? null,
            ]);

            foreach ($group->applications as $app) {
                $profile = $app->user->studentProfile;
                if (! $profile?->hasCompletePersonalDocuments()) {
                    throw ValidationException::withMessages(['anggota' => "Berkas pribadi wajib milik {$app->user->name} perlu dilengkapi di Profil Saya."]);
                }
                $app->update([
                    'status' => 'pending',
                    'cv_path' => $profile->cv_path,
                    'id_card_path' => $profile->id_card_path,
                    'proposal_letter_path' => $paths['surat_pengantar'] ?? null,
                ]);

                $this->saveDocuments($app, $paths);
            }
        });

        return redirect()->route('student.application.create')
            ->with('success', 'Pengajuan kelompok magang berhasil dikirim ke Admin Dinas untuk diverifikasi!');
    }

    /**
     * Mahasiswa anggota kelompok yang berstatus rejected memperbaiki berkas & mengajukan ulang kembali ke kelompoknya.
     */
    public function resubmitGroupMember(Request $request)
    {
        $user = Auth::user();

        if (! $user->studentProfile) {
            return redirect()->route('student.profile.edit')
                ->with('error', 'Silakan lengkapi profil Anda terlebih dahulu.');
        }

        $hasActive = Application::where('user_id', $user->id)
            ->whereIn('status', ['draft', 'pending', 'waiting_approval', 'accepted', 'active', 'completed'])
            ->exists();
        if ($hasActive) {
            return redirect()->route('student.application.create')
                ->with('error', 'Anda sudah memiliki pengajuan magang aktif yang sedang diproses.');
        }

        $application = Application::with(['group', 'unit'])
            ->where('user_id', $user->id)
            ->whereNotNull('group_id')
            ->where('status', 'rejected')
            ->latest()
            ->first();

        if (! $application || ! $application->group) {
            return redirect()->route('student.application.create')
                ->with('error', 'Data pengajuan kelompok yang perlu diperbaiki tidak ditemukan.');
        }

        return $this->resubmitToExistingGroup($request, $application, $application->group);
    }

    /**
     * Proses inti sinkronisasi berkas perbaikan & pengembalian status anggota ke dalam kelompok yang sama.
     */
    protected function resubmitToExistingGroup(Request $request, Application $application, InternshipGroup $group)
    {
        $user = Auth::user();
        $profile = $user->studentProfile;
        $documentProfile = $group->leader?->studentProfile ?? $profile;
        $policy = new ParticipantDocumentPolicy($documentProfile->isSchoolStudent());
        $request->validate($this->campusDocumentRules($policy, replacement: true));

        $cvPath = $profile?->cv_path;
        $idCardPath = $profile?->id_card_path;
        if (! $profile->hasCompletePersonalDocuments()) {
            return redirect()->route('student.profile.edit')->with('error', 'Lengkapi berkas pribadi yang diwajibkan di Profil Saya sebelum mengajukan ulang.');
        }

        $this->withCampusUploads($request, function (array $paths) use ($application, $group, $user, $cvPath, $idCardPath, $request) {
            $newProposalPath = $paths['surat_pengantar'] ?? null;
            $finalProposalPath = $newProposalPath ?: ($application->proposal_letter_path ?: $group->proposal_letter_path);
            $application->update([
                'status' => 'pending',
                'rejection_note' => null,
                'rejection_reason' => null,
                'cv_path' => $cvPath,
                'id_card_path' => $idCardPath,
                'proposal_letter_path' => $finalProposalPath,
            ]);

            $this->saveDocuments($application, $paths);

            // Jika ketua mengunggah surat pengantar baru, perbarui juga surat pengantar kelompok
            if ($newProposalPath && ($application->role_in_group === 'leader' || (int) $group->leader_user_id === (int) $user->id)) {
                $group->update(['proposal_letter_path' => $newProposalPath]);
            }

            // Jika seluruh kelompok sebelumnya ditolak dan Ketua memilih mengajukan ulang seluruh kelompok bersama-sama
            if ($request->boolean('resubmit_entire_group') && ($application->role_in_group === 'leader' || (int) $group->leader_user_id === (int) $user->id)) {
                $rejectedSiblings = Application::with('user.studentProfile')->where('group_id', $group->id)
                    ->where('id', '!=', $application->id)
                    ->where('status', 'rejected')
                    ->get();

                foreach ($rejectedSiblings as $sibling) {
                    $sibProfile = $sibling->user?->studentProfile;
                    $sibCv = $sibProfile?->cv_path ?: $sibling->cv_path;
                    $sibIdCard = $sibProfile?->id_card_path ?: $sibling->id_card_path;
                    $siblingPolicy = new ParticipantDocumentPolicy($sibProfile?->isSchoolStudent() ?? false);
                    $sibTranscript = $sibProfile?->transcript_path ?: $sibling->transcript_path;
                    if ((! $sibCv && $siblingPolicy->required('cv')) || (! $sibIdCard && $siblingPolicy->required('id_card'))
                        || (! $sibTranscript && $siblingPolicy->required('transkrip'))) {
                        throw ValidationException::withMessages(['anggota' => "Berkas pribadi wajib milik {$sibling->user->name} perlu dilengkapi di Profil Saya."]);
                    }
                    $sibProposal = $newProposalPath ?: ($sibling->proposal_letter_path ?: $finalProposalPath);

                    $sibling->update([
                        'status' => 'pending',
                        'rejection_note' => null,
                        'rejection_reason' => null,
                        'cv_path' => $sibCv,
                        'id_card_path' => $sibIdCard,
                        'proposal_letter_path' => $sibProposal,
                    ]);

                    $this->saveDocuments($sibling, $paths);
                }
            }

            // Jika status kelompok sebelumnya rejected atau draft, kembalikan ke pending
            if (in_array($group->status, ['rejected', 'draft'], true)) {
                $group->update([
                    'status' => 'pending',
                    'rejection_reason' => null,
                ]);
            }

            AuditLog::record('GROUP_MEMBER_RESUBMIT', 'Application', $application->id, [
                'group_id' => $group->id,
                'group_name' => $group->name,
                'student_name' => $user->name,
                'resubmit_entire_group' => $request->boolean('resubmit_entire_group'),
            ]);
        });

        return redirect()->route('student.application.create')
            ->with('success', "Perbaikan berkas berhasil dikirim! Anda telah kembali terdaftar aktif pada kelompok '{$group->name}' dan sedang menunggu verifikasi Admin Dinas.");
    }

    private function ensureUnitAcceptsApplications(int $unitId): void
    {
        $unit = Unit::whereKey($unitId)->lockForUpdate()->firstOrFail();
        if (! $unit->accepting_applications) {
            throw ValidationException::withMessages(['unit_id' => self::UNIT_CLOSED]);
        }
    }

    private function campusDocumentRules(ParticipantDocumentPolicy $policy, bool $replacement = false): array
    {
        $rules = [];
        foreach (['surat_pengantar', 'proposal_kampus'] as $field) {
            $rules[$field] = $policy->rule($field, ! $replacement && $policy->required($field));
        }

        return $rules;
    }

    private function saveDocuments(Application $application, array $paths): void
    {
        $documents = [
            'Surat Pengantar' => $application->proposal_letter_path,
            'Proposal Kampus' => $paths['proposal_kampus'] ?? null,
            'CV' => $application->cv_path,
            'KTM / Kartu Identitas' => $application->id_card_path,
        ];

        foreach (array_filter($documents) as $type => $path) {
            $application->documents()->updateOrCreate(['document_type' => $type], ['file_path' => $path]);
        }

        $this->saveTranscript($application);
    }

    /**
     * Transkrip ikut terlampir hanya bila ditampilkan untuk jalur peserta (Pengaturan Sistem). Berkas
     * diambil dari profil peserta, sama seperti CV dan kartu identitas.
     */
    private function saveTranscript(Application $application): void
    {
        $profile = $application->user?->studentProfile;
        if (! $profile || ! (new ParticipantDocumentPolicy($profile->isSchoolStudent()))->enabled('transkrip')) {
            return;
        }

        $path = $profile->transcript_path ?: $application->transcript_path;
        if (! $path) {
            return;
        }

        if ($application->transcript_path !== $path) {
            $application->update(['transcript_path' => $path]);
        }
        $application->documents()->updateOrCreate(['document_type' => Application::TRANSCRIPT_DOCUMENT], ['file_path' => $path]);
    }

    /** Simpan dua unggahan terpisah; bersihkan berkas baru jika transaksi batal. */
    private function withCampusUploads(Request $request, \Closure $persist): mixed
    {
        $storage = app(PrivateDocumentStorage::class);
        $paths = [];
        try {
            foreach (['surat_pengantar', 'proposal_kampus'] as $field) {
                if ($request->hasFile($field)) {
                    $paths[$field] = $storage->storeApplicationDocument($request->file($field));
                    if (! $paths[$field]) {
                        throw ValidationException::withMessages([$field => 'Berkas gagal disimpan. Silakan unggah kembali.']);
                    }
                }
            }
            $result = DB::transaction(fn () => $persist($paths));
        } catch (\Throwable $error) {
            $storage->discard($paths);
            throw $error;
        }

        if ($result === false) {
            $storage->discard($paths);
        }

        return $result;
    }
}
