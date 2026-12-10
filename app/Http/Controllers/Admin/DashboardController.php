<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Maintenance\MaintenanceChecks;
use App\Services\SystemHealth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Executive Analytics & Global Visibility Dashboard (Super Admin & Admin Dinas)
     */
    public function index(Request $request)
    {
        // Sinkronisasi otomatis transisi status magang (ACCEPTED -> ACTIVE bila tanggal mulai telah tiba)
        Application::syncStartedApplications();

        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $agencyId = $isSuperAdmin ? $request->agency_id : $user->agency_profile_id;

        // Base Query Applications
        $appQuery = Application::with(['user.studentProfile', 'unit.agencyProfile', 'placement.evaluation', 'placement.finalreport']);

        // Isolasi Bidang & Multi-Tenant:
        if (! $isSuperAdmin && $user->unit_id) {
            $appQuery->where('unit_id', $user->unit_id);
        } elseif ($agencyId) {
            $appQuery->whereHas('unit', function ($q) use ($agencyId) {
                $q->where('agency_profile_id', $agencyId);
            });
        }

        if ($request->filled('university_id')) {
            $univId = $request->university_id;
            $appQuery->whereHas('user', function ($uq) use ($univId) {
                $uq->where('university_id', $univId);
            });
        }

        // Metrik Agregat Mahasiswa (Direct Database Query Aggregation)
        $statusCounts = (clone $appQuery)->toBase()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $totalStudents = (int) $statusCounts->sum();
        $totalPending = (int) $statusCounts->get('pending', 0) + (int) $statusCounts->get('waiting_approval', 0);
        $totalAccepted = (int) $statusCounts->get('accepted', 0);
        $totalActive = (int) $statusCounts->get('active', 0);
        $totalCompleted = (int) $statusCounts->get('completed', 0);
        $totalRejected = (int) $statusCounts->get('rejected', 0);
        $totalResigned = (int) $statusCounts->get('resigned', 0);

        // Kuota Unit Magang
        $unitsQuery = Unit::with('agencyProfile');
        if (! $isSuperAdmin && $user->unit_id) {
            $unitsQuery->where('id', $user->unit_id);
        } elseif ($agencyId) {
            $unitsQuery->where('agency_profile_id', $agencyId);
        }
        $units = $unitsQuery->get();
        $totalQuotaAvailable = $units->sum('quota');
        $totalUnits = $units->count();

        // Master Counters
        $totalAgencies = AgencyProfile::count();
        $totalUniversities = University::where(fn ($q) => $q->where('institution_type', University::TYPE_COLLEGE)->orWhereNull('institution_type'))->count();
        $totalUsers = User::count();

        $totalMentorsQuery = User::whereIn('role', ['mentor', 'pembimbing']);
        if (! $isSuperAdmin && $user->unit_id) {
            $totalMentorsQuery->where('unit_id', $user->unit_id);
        } elseif ($agencyId) {
            $totalMentorsQuery->where('agency_profile_id', $agencyId);
        }
        $totalMentors = $totalMentorsQuery->count();
        $totalLecturers = User::whereIn('role', ['dosen', 'academic_advisor'])->count();

        // Distribusi Sebaran Instansi & Unit Kerja
        // Agregasi dalam satu query GROUP BY per jenis (mencegah N+1 query).
        $agencies = AgencyProfile::all();
        $agencyStats = [];
        $unitStats = [];
        $percent = fn (int $count) => $totalStudents > 0 ? round(($count / $totalStudents) * 100, 1) : 0;

        $dispusip = AgencyProfile::whereRaw('LOWER(agency_name) LIKE ?', ['%perpustakaan%'])->first()
            ?? AgencyProfile::first();
        $currentAgency = $agencyId ? AgencyProfile::find($agencyId) : $dispusip;
        $targetAgencyId = $currentAgency?->id;

        $targetUnits = (! $isSuperAdmin && $user->unit_id)
            ? Unit::where('id', $user->unit_id)->get()
            : ($targetAgencyId ? Unit::where('agency_profile_id', $targetAgencyId)->get() : $units);

        $countsByUnit = Application::query()
            ->whereIn('unit_id', $targetUnits->pluck('id'))
            ->groupBy('unit_id')
            ->selectRaw('unit_id, COUNT(*) as total')
            ->pluck('total', 'unit_id');

        $totalUnitStudents = (int) $countsByUnit->sum();

        foreach ($targetUnits as $u) {
            $count = (int) ($countsByUnit[$u->id] ?? 0);
            $unitStats[] = [
                'id' => $u->id,
                'name' => $u->name,
                'count' => $count,
                'quota' => (int) $u->quota,
                'percentage' => $totalUnitStudents > 0 ? round(($count / $totalUnitStudents) * 100, 1) : 0,
            ];
        }

        if ($isSuperAdmin) {
            $countsByAgency = Application::query()
                ->join('units', 'units.id', '=', 'applications.unit_id')
                ->groupBy('units.agency_profile_id')
                ->selectRaw('units.agency_profile_id as agency_id, COUNT(*) as total')
                ->pluck('total', 'agency_id');
            $quotaByAgency = Unit::query()
                ->groupBy('agency_profile_id')
                ->selectRaw('agency_profile_id, SUM(quota) as total')
                ->pluck('total', 'agency_profile_id');

            foreach ($agencies as $ag) {
                $count = (int) ($countsByAgency[$ag->id] ?? 0);
                $agencyStats[] = [
                    'id' => $ag->id,
                    'name' => $ag->agency_name,
                    'count' => $count,
                    'quota' => (int) ($quotaByAgency[$ag->id] ?? 0),
                    'percentage' => $percent($count),
                ];
            }
        }

        // Distribusi Kampus Universitas (berdasarkan users.university_id — sudah dirapikan lewat migrasi backfill)
        $universities = University::listable()->get();
        $countsByUniversity = Application::query()
            ->join('users', 'users.id', '=', 'applications.user_id')
            ->when($agencyId, fn ($q) => $q->join('units', 'units.id', '=', 'applications.unit_id')
                ->where('units.agency_profile_id', $agencyId))
            ->whereNotNull('users.university_id')
            ->groupBy('users.university_id')
            ->selectRaw('users.university_id as university_id, COUNT(*) as total')
            ->pluck('total', 'university_id');

        $universityStats = [];
        foreach ($universities as $un) {
            $count = (int) ($countsByUniversity[$un->id] ?? 0);
            if ($count > 0 || $isSuperAdmin) {
                $universityStats[] = [
                    'id' => $un->id,
                    'name' => $un->name,
                    'code' => $un->code,
                    'count' => $count,
                    'percentage' => $percent($count),
                ];
            }
        }

        // Aktivitas Audit Terkini
        $recentAuditLogs = AuditLog::latest()->take(8)->get();

        // Pengajuan Magang Terbaru
        $recentApplications = (clone $appQuery)->latest()->take(6)->get();

        // Perguruan tinggi baru yang belum punya akun portal
        $pendingUniversities = University::needingAdminAccount()->withCount('students')->get();

        // Instansi dinas baru yang belum punya akun admin dinas
        $pendingAgencies = AgencyProfile::whereDoesntHave('users', function ($q) {
            $q->where('role', 'admin');
        })->withCount('units')->get();

        // Fase 1: kampus baru hasil input mandiri mahasiswa (menunggu verifikasi Super Admin)
        $unverifiedUniversities = $isSuperAdmin
            ? University::pendingVerification()->withCount('students')->latest()->take(10)->get()
            : collect();

        // Kesehatan proses latar belakang (scheduler & queue worker) — hanya untuk Super Admin
        // Di environment local (development) scheduler & queue worker biasanya tidak dijalankan,
        // jadi peringatan ini hanya ditampilkan di server (staging/production).
        $systemIssues = ($isSuperAdmin && ! app()->environment('local'))
            ? app(SystemHealth::class)->status()['issues']
            : [];

        // Daftar perawatan (pejabat, cadangan, Super Admin cadangan, disk, dsb.) tampil di semua lingkungan.
        $maintenanceItems = $isSuperAdmin ? app(MaintenanceChecks::class)->items() : [];

        $stats = [
            'total_students' => $totalStudents,
            'total_pending' => $totalPending,
            'total_accepted' => $totalAccepted,
            'total_active' => $totalActive,
            'total_completed' => $totalCompleted,
            'total_rejected' => $totalRejected,
            'total_resigned' => $totalResigned,
            'total_quota_available' => $totalQuotaAvailable,
            'total_units' => $totalUnits,
            'total_agencies' => $totalAgencies,
            'total_universities' => $totalUniversities,
            'total_users' => $totalUsers,
            'total_mentors' => $totalMentors,
            'total_lecturers' => $totalLecturers,
            'pending_universities_count' => $pendingUniversities->count(),
            'pending_agencies_count' => $pendingAgencies->count(),
        ];

        // Matriks 4 Bidang Resmi Dispusip (Monitoring Tim Kerja & Beban Bimbingan)
        $dispusipUnitsQuery = Unit::with([
            'headUser',
            'mentors' => function ($q) {
                $q->withCount([
                    'mentorPlacements as active_students_count' => function ($pq) {
                        $pq->whereHas('application', fn ($aq) => $aq->whereIn('status', ['accepted', 'active']));
                    },
                ]);
            },
            'applications' => function ($q) {
                $q->select('id', 'unit_id', 'status');
            },
        ])
            ->where('agency_profile_id', $dispusip?->id ?? 1);

        if (! $isSuperAdmin && $user->unit_id) {
            $dispusipUnitsQuery->where('id', $user->unit_id);
        }

        $dispusipUnits = $dispusipUnitsQuery->get();

        return view('admin.dashboard', compact(
            'isSuperAdmin',
            'user',
            'stats',
            'agencies',
            'universities',
            'agencyStats',
            'unitStats',
            'universityStats',
            'recentApplications',
            'recentAuditLogs',
            'currentAgency',
            'agencyId',
            'pendingUniversities',
            'pendingAgencies',
            'unverifiedUniversities',
            'systemIssues',
            'maintenanceItems',
            'dispusip',
            'dispusipUnits'
        ));
    }
}
