<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\CertificateTheme;
use App\Models\Evaluation;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\User;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\NotificationService;
use App\Services\PlacementAssignmentService;
use App\Support\EvaluationPolicy;
use App\Support\FinalReportPolicy;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    /** Warna tema masuk ke CSS sertifikat, jadi hanya kode heksadesimal yang diterima. */
    private const HEX_COLOR_RULE = 'regex:/^#(?:[0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/';

    // Menampilkan daftar mahasiswa yang siap cetak sertifikat (Multi-Tenant Scoped)
    public function index()
    {
        $user = Auth::user();

        // 1. Sinkronisasi otomatis mahasiswa yang sudah ACC laporan, tuntas evaluasi, dan terisi logbook agar statusnya lulus (completed)
        $reportRequiredForEveryone = FinalReportPolicy::requiredForSchool(false) && FinalReportPolicy::requiredForSchool(true);
        $candidates = Placement::whereHas('application', function ($q) {
            $q->whereIn('status', ['accepted', 'active']);
        })->when($reportRequiredForEveryone, fn ($query) => $query->whereHas('finalreport', fn ($report) => $report->where('status', 'approved')))
            ->with(['application.user.studentProfile', 'evaluation', 'finalreport'])
            ->whereHas('evaluation')
            ->whereHas('logbooks')
            ->get();

        foreach ($candidates as $cand) {
            $cand->syncCompletionStatus();
        }

        // 2. Ambil aplikasi yang sudah berstatus completed dan siap cetak sertifikat
        $query = Application::with([
            'user.studentProfile',
            'unit.agencyProfile',
            'placement.evaluation',
            'placement.finalreport',
            'placement.pembimbing',
        ])
            ->where('status', 'completed')
            ->whereHas('placement', fn ($query) => $query->whereHas('evaluation')->whereHas('logbooks'))
            ->with('placement', fn ($query) => $query->withCount('logbooks'));

        // Multi-Tenant & Isolasi Bidang:
        if ($user && ! $user->isSuperAdmin() && $user->unit_id) {
            $query->where('unit_id', $user->unit_id);
        } elseif ($user && $user->agency_profile_id !== null) {
            $query->whereHas('unit', function ($q) use ($user) {
                $q->where('agency_profile_id', $user->agency_profile_id);
            });
        }

        // Pencarian Cepat Nama Mahasiswa / Kampus / NIM
        $search = request('search');
        if (! empty($search)) {
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->whereHas('user', function ($uq) use ($search, $like) {
                $uq->where('name', $like, "%{$search}%")
                    ->orWhereHas('studentProfile', fn ($sp) => $sp->where('universitas', $like, "%{$search}%")->orWhere('nim', $like, "%{$search}%"));
            });
        }

        // Certificate Gate: hanya tampilkan yang benar-benar memenuhi seluruh syarat penerbitan
        $eligibleApps = $query->latest('id')->get()->filter(fn (Application $app) => $app->isCertificateEligible())->values();

        // Pagination 10 mahasiswa per halaman agar tampilan tetap ringan & rapi saat data berjumlah banyak
        $perPage = 10;
        $page = (int) request()->get('page', 1);
        $applications = new LengthAwarePaginator(
            $eligibleApps->forPage($page, $perPage)->values(),
            $eligibleApps->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $activeTheme = CertificateTheme::getActive();
        $allThemes = CertificateTheme::orderByDesc('year')->get();

        $canManageTheme = $this->canManageCertificateTheme();

        return view('admin.certificates.index', compact('applications', 'activeTheme', 'allThemes', 'eligibleApps', 'canManageTheme'));
    }

    // Pratinjau & Cetak E-Sertifikat Lengkap (Format Resmi Mahasiswa & Transkrip 2 Halaman)
    public function show($placementId)
    {
        $user = Auth::user();
        $placement = Placement::with('application')->findOrFail($placementId);
        if ($user && ! $user->isSuperAdmin() && $user->unit_id && optional($placement->application)->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses ke sertifikat bidang lain.');
        }
        $this->ensureSameAgency($placement->application);

        $data = \App\Http\Controllers\Student\CertificateController::getCertificateData($placementId, $user);
        $data['certificateRecord'] = Certificate::where('placement_id', $placementId)->first();

        return view('certificates.internship_certificate', $data);
    }

    // Generate & Cetak E-Sertifikat
    public function generate($placementId)
    {
        $placement = Placement::with(['application.user'])->findOrFail($placementId);

        if (! $placement->application || ! $placement->application->isCertificateEligible()) {
            abort(403, 'Sertifikat belum dapat diterbitkan karena syarat kelulusan belum terpenuhi.');
        }

        $user = Auth::user();
        if ($user && ! $user->isSuperAdmin() && $user->unit_id && optional($placement->application)->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menerbitkan sertifikat bidang lain.');
        }
        $this->ensureSameAgency($placement->application);

        $year = date('Y');
        if ($placement->application && $placement->application->end_date) {
            $year = date('Y', strtotime($placement->application->end_date));
        }
        $theme = CertificateTheme::getActive((int) $year);
        $paddedId = str_pad($placement->id, 4, '0', STR_PAD_LEFT);
        $certNumber = $placement->certificate_number ?: $theme->formatNumber($paddedId, (int) $year);

        if (empty($placement->certificate_number) || empty($placement->certificate_hash)) {
            $placement->certificate_number = $certNumber;
            $placement->certificate_hash = $placement->certificate_hash ?: Str::random(32);
            $placement->save();
        }

        $certificate = Certificate::firstOrCreate(
            ['placement_id' => $placement->id],
            [
                'certificate_number' => $certNumber,
                'file_path' => 'certificates/'.str_replace('/', '_', $certNumber).'.pdf',
                'approval_status' => 'waiting_approval',
                'issued_at' => now()->toDateString(),
            ]
        );

        // Hanya saat pertama terbit: halaman ini dibuka lewat tautan (GET), jadi membuka ulang atau menyegarkannya
        // tidak boleh mengirim notifikasi kembar ke Atasan. Pengajuan ulang setelah revisi punya notifikasinya sendiri.
        if ($certificate->wasRecentlyCreated) {
            NotificationService::notifySupervisorForCertificate($certificate);
        }

        $data = \App\Http\Controllers\Student\CertificateController::getCertificateData($placementId, $user);
        $data['certificateRecord'] = $certificate;

        return view('certificates.internship_certificate', $data)
            ->with('success', 'Sertifikat magang berhasil diterbitkan dan diteruskan ke Atasan (Tim Kerja Umum & Kepegawaian) untuk disahkan (ACC).');
    }

    /**
     * Halaman Khusus Pusat Perbaikan & Revisi Sertifikat Magang
     */
    public function revision($placementId)
    {
        $placement = Placement::with([
            'application.user.studentProfile',
            'application.unit.agencyProfile',
            'evaluation',
            'finalreport',
            'logbooks',
            'certificate',
            'mentor',
            'pembimbing',
            'academicAdvisor',
        ])->findOrFail($placementId);

        $application = $placement->application;
        $user = Auth::user();
        if ($user && ! $user->isSuperAdmin() && $user->unit_id && optional($application)->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk merevisi sertifikat bidang lain.');
        }
        $this->ensureSameAgency($application);

        $student = $application?->user;
        $profile = $student?->studentProfile;
        $evaluation = $placement->evaluation;
        $certificate = $placement->certificate;

        if (! $certificate) {
            $year = date('Y');
            $paddedId = str_pad($placement->id, 3, '0', STR_PAD_LEFT);
            $certificate = Certificate::firstOrCreate(
                ['placement_id' => $placement->id],
                [
                    'certificate_number' => $placement->certificate_number ?: "SERT/{$paddedId}/DISPUSIP-SBY/{$year}",
                    'file_path' => 'certificates/'.$placement->id.'.pdf',
                    'approval_status' => 'revision',
                    'issued_at' => now()->toDateString(),
                    'notes' => 'Memerlukan peninjauan dan perbaikan data dari Admin.',
                ]
            );
        }

        $agencyProfileId = $application->unit?->agency_profile_id ?? Auth::user()->agency_profile_id ?? 1;

        $mentors = User::where('role', 'mentor')
            ->when($agencyProfileId, fn ($q) => $q->where('agency_profile_id', $agencyProfileId))
            ->when(! $user->isSuperAdmin() && $user->unit_id, fn ($q) => $q->where('unit_id', $user->unit_id))
            ->orderBy('name')
            ->get();

        $units = (! $user->isSuperAdmin() && $user->unit_id)
            ? Unit::where('id', $user->unit_id)->get()
            : Unit::where('agency_profile_id', $agencyProfileId)->orderBy('name')->get();

        $logbookCount = $placement->logbooks()->count();
        $verifiedLogbookCount = $placement->logbooks()->where('status', 'approved')->count();
        $gradeThresholds = app(DocumentSettingsResolver::class)->forCertificate($placement)->gradeThresholds();

        return view('admin.certificates.revision', compact(
            'placement',
            'application',
            'student',
            'profile',
            'evaluation',
            'certificate',
            'mentors',
            'units',
            'logbookCount',
            'verifiedLogbookCount',
            'gradeThresholds'
        ));
    }

    /**
     * Simpan Perubahan Terintegrasi (Nilai, Biodata Mahasiswa, Periode, dll.) & Ajukan Ulang ke Atasan
     */
    public function updateRevision(Request $request, $placementId)
    {
        $placement = Placement::with([
            'application.user.studentProfile',
            'application.unit',
            'evaluation',
            'certificate',
        ])->findOrFail($placementId);

        $request->validate([
            'student_name' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'universitas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'nilai_disiplin' => 'required|numeric|min:0|max:100',
            'nilai_kinerja' => 'required|numeric|min:0|max:100',
            'nilai_laporan' => 'required|numeric|min:0|max:100',
            'nilai_akademik' => 'nullable|numeric|min:0|max:100',
            'resolution_note' => 'nullable|string|max:1000',
            'action' => 'required|in:resubmit,save_draft',
        ]);

        $user = Auth::user();
        $application = $placement->application;
        if ($user && ! $user->isSuperAdmin() && $user->unit_id && optional($application)->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk merevisi sertifikat bidang lain.');
        }
        $this->ensureSameAgency($application);

        // Bidang tujuan harus milik dinas yang sama; mentor harus akun mentor resmi dinas penempatan
        if ($request->filled('unit_id') && ! Unit::where('id', $request->unit_id)->where('agency_profile_id', $application->unit?->agency_profile_id)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Bidang yang dipilih bukan bagian dari instansi penempatan peserta magang ini.');
        }
        if ($request->filled('mentor_id')) {
            app(PlacementAssignmentService::class)->resolveMentor($application, (int) $request->mentor_id);
        }

        $student = $application->user;
        $profile = $student->studentProfile;

        DB::transaction(function () use ($request, $placement, $application, $student, $profile, $user) {
            // 1. Update Aspek Data Mahasiswa & Magang
            $student->update([
                'name' => $request->student_name,
            ]);

            if ($profile) {
                $profile->update([
                    'nim' => $request->nim,
                    'universitas' => $request->universitas,
                    'jurusan' => $request->jurusan,
                ]);
            }

            $application->update([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'unit_id' => (! $user->isSuperAdmin() && $user->unit_id) ? $user->unit_id : ($request->unit_id ?: $application->unit_id),
            ]);

            if ($request->filled('mentor_id')) {
                $placement->update([
                    'mentor_id' => $request->mentor_id,
                    'pembimbing_id' => $request->mentor_id,
                ]);
            }

            // 2. Update Aspek Nilai Evaluasi (Hitung ulang adaptif)
            $disiplin = (float) $request->nilai_disiplin;
            $kinerja = (float) $request->nilai_kinerja;
            $laporan = (float) $request->nilai_laporan;
            $akademik = $request->filled('nilai_akademik') ? (float) $request->nilai_akademik : 0;

            $dinasAvg = round(($disiplin + $kinerja + $laporan) / 3, 2);

            $evaluation = $placement->evaluation ?? new Evaluation(['placement_id' => $placement->id]);
            $univ = $evaluation->getUniversity();
            $policy = EvaluationPolicy::for($univ, $placement);
            $scheme = $policy->scheme;
            $weightMentor = $policy->weightMentor;
            $weightLecturer = $policy->weightLecturer;

            if ($scheme === 'mentor_only' || $weightLecturer === 0) {
                $finalScore = $dinasAvg;
            } elseif ($weightMentor === 0) {
                $finalScore = $akademik > 0 ? $akademik : $dinasAvg;
            } else {
                $finalScore = round(($dinasAvg * ($weightMentor / 100)) + ($akademik * ($weightLecturer / 100)), 2);
            }

            $evaluation->fill([
                'placement_id' => $placement->id,
                'nilai_disiplin' => (int) round($disiplin),
                'nilai_kinerja' => (int) round($kinerja),
                'nilai_laporan' => (int) round($laporan),
                'nilai_akademik' => (int) round($akademik),
                'nilai_dosen' => $akademik,
                'score_attitude' => $disiplin,
                'score_mastery' => $kinerja,
                'score_report' => $laporan,
                'catatan' => $request->catatan_evaluasi ?: $evaluation->catatan,
            ]);
            $thresholds = app(DocumentSettingsResolver::class)->forCertificate($placement)->gradeThresholds();
            $evaluation->recordFinalScore($finalScore, $thresholds);
            $evaluation->save();
            $grade = $evaluation->grade;

            // 3. Update Status Sertifikat
            $certificate = $placement->certificate ?? Certificate::firstOrCreate(
                ['placement_id' => $placement->id],
                [
                    'certificate_number' => $placement->certificate_number ?: 'SERT/'.str_pad($placement->id, 3, '0', STR_PAD_LEFT).'/DISPUSIP-SBY/'.date('Y'),
                    'file_path' => 'certificates/'.$placement->id.'.pdf',
                    'issued_at' => now()->toDateString(),
                ]
            );

            if ($request->action === 'resubmit') {
                $resolutionText = $request->resolution_note
                    ? "Perbaikan oleh {$user->name}: ".$request->resolution_note
                    : "Telah diperbaiki oleh {$user->name} sesuai catatan atasan.";

                $certificate->update([
                    'approval_status' => 'waiting_approval',
                    'notes' => $resolutionText,
                ]);

                NotificationService::notifySupervisorForCertificate($certificate);

                AuditLog::record('CERTIFICATE_REVISION_RESUBMITTED', 'Certificate', $certificate->id, [
                    'student_name' => $student->name,
                    'old_status' => 'revision',
                    'new_status' => 'waiting_approval',
                    'final_score' => $finalScore,
                    'grade' => $grade,
                    'resubmitted_by' => $user->name,
                    'resolution_note' => $request->resolution_note,
                ]);
            } else {
                AuditLog::record('CERTIFICATE_REVISION_DRAFT_SAVED', 'Certificate', $certificate->id, [
                    'student_name' => $student->name,
                    'final_score' => $finalScore,
                    'grade' => $grade,
                    'updated_by' => $user->name,
                ]);
            }
        });

        if ($request->action === 'resubmit') {
            return redirect()->route('admin.certificates.index')
                ->with('success', "Seluruh data dan nilai evaluasi magang atas nama {$student->name} berhasil diperbarui dan telah diajukan ulang ke Atasan untuk pengesahan (ACC)!");
        }

        return redirect()->back()
            ->with('success', 'Draf perbaikan berhasil disimpan. Anda dapat memeriksa pratinjau atau mengajukan ulang ke Atasan kapan saja.');
    }

    /**
     * Simpan / Perbarui Pengaturan Tema Warna & Pejabat TTE Sertifikat Tahunan
     */
    public function updateTheme(Request $request)
    {
        $user = Auth::user();
        // Tema berlaku untuk sertifikat SEMUA instansi, jadi hanya penerbitnya yang boleh mengubah
        abort_unless($this->canManageCertificateTheme(), 403, 'Tema & penandatangan sertifikat hanya dapat diubah oleh Super Admin atau Admin Utama Dispusip.');

        $isDesignOnly = $request->input('save_mode') === 'design_only';

        if ($isDesignOnly) {
            $validated = $request->validate([
                'year' => 'required|integer|min:2020|max:2099',
                'theme_name' => 'required|string|max:255',
                'primary_color' => ['required', 'string', 'max:20', self::HEX_COLOR_RULE],
                'secondary_color' => ['required', 'string', 'max:20', self::HEX_COLOR_RULE],
                'accent_color' => ['required', 'string', 'max:20', self::HEX_COLOR_RULE],
                'is_active' => 'nullable',
            ]);

            $existingTheme = CertificateTheme::where('year', (int) $validated['year'])->first();
            $fallbackTheme = $existingTheme ?? CertificateTheme::getActive();

            $themeData = [
                'theme_name' => $validated['theme_name'],
                'primary_color' => $validated['primary_color'],
                'secondary_color' => $validated['secondary_color'],
                'accent_color' => $validated['accent_color'],
                'is_active' => true,
            ];

            // Jika belum ada data TTE untuk tahun ini, gunakan dari fallback/request agar kolom database NOT NULL tetap terpenuhi
            if (! $existingTheme) {
                $themeData['number_format_pattern'] = $request->input('number_format_pattern') ?: ($fallbackTheme->number_format_pattern ?? '400.14.5.4/{NUMBER}/436.7.17/{YEAR}');
                $themeData['signee_name'] = $request->input('signee_name') ?: ($fallbackTheme->signee_name ?? 'Dra. NOVELIJA, SH');
                $themeData['signee_position'] = $request->input('signee_position') ?: ($fallbackTheme->signee_position ?? 'Sekretaris');
                $themeData['signee_rank'] = $request->input('signee_rank') ?: ($fallbackTheme->signee_rank ?? 'PEMBINA TK I');
                $themeData['signee_nip'] = $request->input('signee_nip') ?: ($fallbackTheme->signee_nip ?? '');
                $themeData['mandate_text'] = $request->input('mandate_text') ?: ($fallbackTheme->mandate_text ?? 'a.n. Kepala Dinas Perpustakaan dan Kearsipan Kota Surabaya');
                $themeData['city'] = $request->input('city') ?: ($fallbackTheme->city ?? 'Surabaya');
            }

            $theme = CertificateTheme::updateOrCreate(
                ['year' => (int) $validated['year']],
                $themeData
            );

            if ($request->boolean('is_active', true)) {
                CertificateTheme::where('id', '!=', $theme->id)->update(['is_active' => false]);
                $theme->update(['is_active' => true]);
            }

            AuditLog::record('CERTIFICATE_THEME_DESIGN_UPDATED', 'CertificateTheme', $theme->id, [
                'year' => $theme->year,
                'theme_name' => $theme->theme_name,
                'mode' => 'design_only',
                'updated_by' => $user->name,
            ]);

            return redirect()->route('admin.certificates.index', ['tab' => 'settings'])
                ->with('success', "Tema Desain Tahun {$theme->year} ({$theme->theme_name}) berhasil disimpan!");
        }

        $validated = $request->validate([
            'year' => 'required|integer|min:2020|max:2099',
            'theme_name' => 'required|string|max:255',
            'primary_color' => ['required', 'string', 'max:20', self::HEX_COLOR_RULE],
            'secondary_color' => ['required', 'string', 'max:20', self::HEX_COLOR_RULE],
            'accent_color' => ['required', 'string', 'max:20', self::HEX_COLOR_RULE],
            'number_format_pattern' => 'required|string|max:255',
            'signee_name' => 'required|string|max:255',
            'signee_position' => 'required|string|max:255',
            'signee_rank' => 'nullable|string|max:255',
            'signee_nip' => 'nullable|string|max:50',
            'mandate_text' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'is_active' => 'nullable',
        ]);

        $theme = CertificateTheme::updateOrCreate(
            ['year' => (int) $validated['year']],
            [
                'theme_name' => $validated['theme_name'],
                'primary_color' => $validated['primary_color'],
                'secondary_color' => $validated['secondary_color'],
                'accent_color' => $validated['accent_color'],
                'number_format_pattern' => $validated['number_format_pattern'],
                'signee_name' => $validated['signee_name'],
                'signee_position' => $validated['signee_position'],
                'signee_rank' => $validated['signee_rank'] ?? 'PEMBINA TK I',
                'signee_nip' => $validated['signee_nip'] ?? '',
                'mandate_text' => ($validated['mandate_text'] ?? null) ?: 'a.n. Kepala Dinas Perpustakaan dan Kearsipan Kota Surabaya',
                'city' => $validated['city'] ?: 'Surabaya',
                'is_active' => true,
            ]
        );

        if ($request->boolean('is_active', true)) {
            CertificateTheme::where('id', '!=', $theme->id)->update(['is_active' => false]);
            $theme->update(['is_active' => true]);
        }

        AuditLog::record('CERTIFICATE_THEME_UPDATED', 'CertificateTheme', $theme->id, [
            'year' => $theme->year,
            'theme_name' => $theme->theme_name,
            'updated_by' => $user->name,
        ]);

        return redirect()->route('admin.certificates.index', ['tab' => 'settings'])
            ->with('success', "Tema Desain & Data TTE Sertifikat Tahun {$theme->year} ({$theme->theme_name}) berhasil disimpan!");
    }

    /**
     * Peserta lulus yang dijadikan contoh pratinjau: pilihan ($id) bila ada dan boleh diakses, selain itu yang terbaru.
     */
    public function samplePlacement(?int $id): ?Placement
    {
        $user = Auth::user();

        $samples = Placement::whereHas('application', function ($aq) use ($user) {
            $aq->where('status', 'completed');
            if ($user && $user->agency_profile_id !== null) {
                $aq->whereHas('unit', fn ($uq) => $uq->where('agency_profile_id', $user->agency_profile_id));
            }
        });

        $placement = $id ? (clone $samples)->whereKey($id)->first() : null;

        return $placement ?? $samples->latest('id')->first();
    }

    /**
     * Pratinjau ukuran penuh hasil generate sertifikat dengan nilai form tema yang BELUM disimpan.
     * Memakai data mahasiswa nyata sebagai contoh; tidak ada data yang disimpan (transaksi di-rollback).
     */
    public function previewTheme(Request $request)
    {
        $user = Auth::user();
        if ($user && ! $user->isSuperAdmin() && $user->unit_id) {
            abort(403, 'Hanya Admin Utama atau Super Admin yang dapat melihat pratinjau tema sertifikat dinas.');
        }

        $hex = ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        $v = $request->validate([
            'year' => 'nullable|integer|min:2020|max:2099',
            'theme_name' => 'nullable|string|max:255',
            'primary_color' => $hex,
            'secondary_color' => $hex,
            'accent_color' => $hex,
            'number_format_pattern' => 'nullable|string|max:255',
            'signee_name' => 'nullable|string|max:255',
            'signee_position' => 'nullable|string|max:255',
            'signee_rank' => 'nullable|string|max:255',
            'signee_nip' => 'nullable|string|max:50',
            'mandate_text' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'sample_placement_id' => 'nullable|integer',
        ]);

        // Nilai form menimpa tema aktif; yang kosong memakai nilai tema aktif (tidak disimpan)
        $base = CertificateTheme::getActive();
        $theme = new CertificateTheme(array_merge($base->only([
            'year', 'theme_name', 'primary_color', 'secondary_color', 'accent_color', 'number_format_pattern',
            'signee_name', 'signee_position', 'signee_rank', 'signee_nip', 'mandate_text', 'city',
        ]), array_filter(collect($v)->except('sample_placement_id')->all(), fn ($x) => $x !== null && $x !== '')));

        $placement = $this->samplePlacement($v['sample_placement_id'] ?? null);

        if (! $placement) {
            return redirect()->route('admin.certificates.index', ['tab' => 'settings'])
                ->with('error', 'Belum ada peserta magang yang lulus untuk dijadikan contoh pratinjau sertifikat.');
        }

        // getCertificateData dapat menerbitkan nomor/hash bila kosong — di-rollback agar pratinjau tidak mengubah data
        DB::beginTransaction();
        try {
            $data = \App\Http\Controllers\Student\CertificateController::getCertificateData($placement->id, $user);
        } finally {
            DB::rollBack();
        }

        $data['theme'] = $theme;
        $data['themePreview'] = true;
        $data['certificateRecord'] = Certificate::where('placement_id', $placement->id)->first();

        return view('certificates.internship_certificate', $data);
    }

    /**
     * Aktifkan salah satu tema tahunan sebagai tema aktif
     */
    public function activateTheme($id)
    {
        $user = Auth::user();
        // Tema berlaku untuk sertifikat SEMUA instansi, jadi hanya penerbitnya yang boleh mengubah
        abort_unless($this->canManageCertificateTheme(), 403, 'Tema & penandatangan sertifikat hanya dapat diubah oleh Super Admin atau Admin Utama Dispusip.');

        $theme = CertificateTheme::findOrFail($id);
        CertificateTheme::where('id', '!=', $theme->id)->update(['is_active' => false]);
        $theme->update(['is_active' => true]);

        AuditLog::record('CERTIFICATE_THEME_ACTIVATED', 'CertificateTheme', $theme->id, [
            'year' => $theme->year,
            'theme_name' => $theme->theme_name,
            'activated_by' => $user->name,
        ]);

        return redirect()->route('admin.certificates.index', ['tab' => 'settings'])
            ->with('success', "Tema Tahun {$theme->year} ({$theme->theme_name}) sekarang menjadi tema sertifikat aktif!");
    }

    /**
     * Cetak Kolektif Seluruh E-Sertifikat yang Telah Disahkan (ACC) oleh Atasan
     */
    public function batchPrint(Request $request)
    {
        $user = Auth::user();

        $query = Placement::whereHas('certificate', function ($cq) {
            $cq->where('approval_status', 'approved');
        })->whereHas('application', function ($aq) use ($user) {
            $aq->where('status', 'completed');
            if ($user && ! $user->isSuperAdmin() && $user->unit_id) {
                $aq->where('unit_id', $user->unit_id);
            } elseif ($user && $user->agency_profile_id !== null) {
                $aq->whereHas('unit', fn ($uq) => $uq->where('agency_profile_id', $user->agency_profile_id));
            }
        })->with(['application.user', 'application.unit', 'certificate']);

        if ($request->filled('unit_id')) {
            $query->whereHas('application', fn ($aq) => $aq->where('unit_id', $request->unit_id));
        }

        $placements = $query->latest('id')->get();

        if ($placements->isEmpty()) {
            return redirect()->route('admin.certificates.index')
                ->with('error', 'Belum ada sertifikat yang telah disahkan (ACC) oleh Atasan untuk dicetak kolektif.');
        }

        $certificatesData = [];
        foreach ($placements as $p) {
            $data = \App\Http\Controllers\Student\CertificateController::getCertificateData($p->id, $user);
            $data['certificateRecord'] = $p->certificate;
            $certificatesData[] = $data;
        }

        return view('certificates.batch_print', compact('certificatesData'));
    }

    /**
     * Admin Dinas hanya boleh membuka/merevisi/menerbitkan sertifikat mahasiswa di instansinya sendiri.
     * (Pemeriksaan bidang untuk Admin Bidang dilakukan terpisah di masing-masing aksi.)
     */
    private function ensureSameAgency($application): void
    {
        $user = Auth::user();
        if (! $user || $user->isSuperAdmin() || $user->agency_profile_id === null) {
            return;
        }

        $application?->loadMissing('unit');
        abort_unless(
            $application && (int) $application->unit?->agency_profile_id === (int) $user->agency_profile_id,
            403,
            'Anda tidak memiliki hak akses ke sertifikat instansi lain.'
        );
    }

    /**
     * certificate_themes bersifat global (per tahun, tanpa kolom instansi) dan tercetak di sertifikat
     * semua instansi. Yang boleh mengubahnya: Super Admin, atau Admin Dinas Utama (tanpa bidang)
     * dari Dispusip selaku penerbit sertifikat. Admin dinas lain dan Admin Bidang tidak boleh.
     */
    private function canManageCertificateTheme(): bool
    {
        $user = Auth::user();
        if (! $user) {
            return false;
        }
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->role !== 'admin' || $user->unit_id || $user->agency_profile_id === null) {
            return false;
        }

        $issuerId = AgencyProfile::certificateIssuerId();

        return $issuerId !== null && (int) $issuerId === (int) $user->agency_profile_id;
    }
}
