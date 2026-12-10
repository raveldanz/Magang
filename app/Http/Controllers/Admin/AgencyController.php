<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\User;
use App\Support\SafeUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgencyController extends Controller
{
    /**
     * Master Data Instansi Dinas Pemerintah Kota
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        // Multi-Tenant / Dinas Admin: Langsung arahkan ke instansi miliknya
        if (! $isSuperAdmin && $user->agency_profile_id) {
            return redirect()->route('admin.agencies.show', $user->agency_profile_id);
        }

        // Khusus ekosistem Dispusip Surabaya: Jika sistem berjalan untuk Dispusip (single agency)
        // dan tidak meminta view daftar eksplisit (?list=1), langsung buka Pusat Kendali Dispusip lengkap
        $like = \DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $dispusip = AgencyProfile::where('agency_name', $like, '%perpustakaan%')
            ->orWhere('acronym', $like, '%dispusip%')
            ->first();

        if ($dispusip && AgencyProfile::count() <= 1 && ! $request->has('list') && ! $request->has('search')) {
            return redirect()->route('admin.agencies.show', $dispusip->id);
        }

        $query = AgencyProfile::with(['units', 'users', 'agencyAdmin'])
            ->withCount('units')
            ->withExists([
                'users as has_admin_account' => function ($q) {
                    $q->where('role', 'admin');
                },
            ])
            ->orderBy('has_admin_account', 'asc')
            ->orderBy('updated_at', 'desc');

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $like = \DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('agency_name', $like, "%{$search}%")
                    ->orWhere('government_name', $like, "%{$search}%")
                    ->orWhere('email', $like, "%{$search}%")
                    ->orWhere('city', $like, "%{$search}%");
            });
        }

        $agencies = $query->get()->map(function ($ag) {
            $ag->total_quota = $ag->units->sum('quota');
            $ag->total_mentors = $ag->users->whereIn('role', ['mentor', 'pembimbing'])->count();
            $ag->total_admins = $ag->users->where('role', 'admin')->count();

            return $ag;
        });

        // Count un-provisioned agency accounts
        $unregisteredCount = AgencyProfile::whereDoesntHave('users', function ($q) {
            $q->where('role', 'admin');
        })->count();

        // Macro Statistics se-Pemerintah Kota Surabaya
        $macroStats = [
            'total_agencies' => AgencyProfile::count(),
            'total_units' => Unit::count(),
            'total_quota' => Unit::sum('quota'),
            'total_filled' => Application::occupyingQuota()->count(),
            'total_staff' => User::whereNotNull('agency_profile_id')->whereIn('role', ['admin', 'mentor', 'pembimbing'])->count(),
        ];

        return view('admin.agencies.index', compact('agencies', 'isSuperAdmin', 'unregisteredCount', 'macroStats'));
    }

    /**
     * Pusat Kendali & Manajemen Alur Terpadu Instansi Dinas (Agency Management Hub)
     */
    public function show($id)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        // Multi-Tenant Check: Non-superadmin hanya boleh mengakses dinasnya sendiri
        if (! $isSuperAdmin && (int) $user->agency_profile_id !== (int) $id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengelola instansi ini.');
        }

        $agency = AgencyProfile::with([
            'units' => function ($uq) {
                // Kuota terisi = definisi yang sama dengan Unit::occupied_count
                // (diterima/aktif dan masa magangnya belum berakhir)
                $uq->withCount([
                    'applications as accepted_count' => fn ($aq) => $aq->occupyingQuota(),
                ])->orderBy('name');
            },
            'users' => function ($uq) {
                $uq->whereIn('role', ['admin', 'supervisor', 'mentor', 'pembimbing'])->orderBy('name');
            },
        ])->findOrFail($id);

        // Ambil data pengajuan magang yang masuk ke unit-unit dinas ini,
        // diurutkan dari yang paling butuh tindakan (Application::actionPriority), lalu terbaru.
        $unitIds = $agency->units->pluck('id');
        $applications = Application::with([
            'user.studentProfile',
            'user.universityRelation',
            'unit',
            'placement.mentor',
            'placement.pembimbing',
            'placement.finalreport',
            'placement.evaluation',
        ])
            ->whereIn('unit_id', $unitIds)
            ->orderByActionPriority()
            ->get();

        $priorities = $applications->mapWithKeys(fn ($app) => [$app->id => $app->actionPriority()]);

        // Mahasiswa yang sedang magang di lapangan (status active); yang mentornya belum ada ditaruh di atas
        $activePlacements = Placement::with([
            'application.user.studentProfile',
            'application.unit',
            'mentor',
            'pembimbing',
        ])
            ->withCount('logbooks')
            ->whereHas('application', function ($aq) use ($unitIds) {
                $aq->whereIn('unit_id', $unitIds)->where('status', 'active');
            })
            ->latest()
            ->get()
            ->sortBy(fn ($p) => ($p->mentor_id || $p->pembimbing_id) ? 1 : 0)
            ->values();

        // Mahasiswa yang telah menyelesaikan magang (status completed) & sertifikat kelulusan
        $completedPlacements = Placement::with([
            'application.user.studentProfile',
            'application.unit',
            'certificate',
            'evaluation',
        ])
            ->whereHas('application', function ($aq) use ($unitIds) {
                $aq->whereIn('unit_id', $unitIds)->where('status', 'completed');
            })
            ->latest('id')
            ->get();

        // Metrik khusus dinas ini
        $totalUnits = $agency->units->count();
        $totalQuota = $agency->units->sum('quota');
        $totalFilled = $agency->units->sum('accepted_count');
        $totalRemaining = max(0, $totalQuota - $totalFilled);

        $adminUsers = $agency->users->where('role', 'admin')->values();
        $supervisorUsers = $agency->users->where('role', 'supervisor')->values();
        $mentorUsers = $agency->users->whereIn('role', ['mentor', 'pembimbing'])->values();

        // Bandingkan sebagai string: status di-cast ke enum, sehingga where('status', '...') pada Collection selalu 0
        $pendingAppsCount = $applications->filter(fn ($app) => in_array($app->statusValue(), ['pending', 'waiting_approval'], true))->count();
        $acceptedAppsCount = $applications->filter(fn ($app) => $app->statusValue() === 'accepted')->count();

        $stats = [
            'total_units' => $totalUnits,
            'total_quota' => $totalQuota,
            'total_filled' => $totalFilled,
            'total_remaining' => $totalRemaining,
            'total_admins' => $adminUsers->count(),
            'total_supervisors' => $supervisorUsers->count(),
            'total_mentors' => $mentorUsers->count(),
            'total_applications' => $applications->count(),
            'pending_applications' => $pendingAppsCount,
            'accepted_applications' => $acceptedAppsCount,
            'active_students' => $activePlacements->count(),
            'completed_students' => $completedPlacements->count(),
            'needs_action' => $priorities->filter(fn ($p) => $p <= Application::ACTION_THRESHOLD)->count(),
        ];

        return view('admin.agencies.show', compact(
            'agency',
            'isSuperAdmin',
            'stats',
            'adminUsers',
            'supervisorUsers',
            'mentorUsers',
            'applications',
            'activePlacements',
            'completedPlacements'
        ));
    }

    public function create()
    {
        $this->ensureSuperAdmin('Hanya Super Administrator yang dapat menambah instansi baru.');

        return view('admin.agencies.create');
    }

    public function store(Request $request)
    {
        $this->ensureSuperAdmin('Hanya Super Administrator yang dapat menambah instansi baru.');
        $request->validate([
            'agency_name' => 'required|string|max:255',
            'government_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:agency_profiles,email',
            'phone' => 'nullable|string|max:50',
            'address' => 'required|string',
            'signee_name' => 'nullable|string|max:255',
            'signee_nip' => 'nullable|string|max:50',
            'signee_position' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'city' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $cleanName = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $request->agency_name ?? 'agency'));
            $filename = $cleanName.'_'.time().'.'.SafeUpload::extension($file, ['jpg', 'jpeg', 'png', 'webp'], 'png');
            $targetDir = public_path('images/logos');
            if (! File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            $logoPath = 'images/logos/'.$filename;
        }

        $agency = AgencyProfile::create([
            'government_name' => $request->government_name ?? 'Pemerintah Kota Surabaya',
            'agency_name' => $request->agency_name,
            'email' => strtolower(trim($request->email)),
            'phone' => $request->phone,
            'address' => $request->address,
            'signee_name' => $request->signee_name ?? 'Kepala Dinas',
            'signee_nip' => $request->signee_nip ?? '-',
            'signee_position' => $request->signee_position ?? 'Kepala Dinas',
            'website' => $request->website,
            'city' => $request->city ?? 'Surabaya',
            'logo' => $logoPath,
        ]);

        AuditLog::record('AGENCY_CREATE', 'AgencyProfile', $agency->id, [
            'name' => $agency->agency_name,
            'email' => $agency->email,
        ]);

        return redirect()->route('admin.agencies.index')
            ->with('success', "Instansi Dinas '{$agency->agency_name}' berhasil ditambahkan ke sistem! Anda dapat segera membuatkan akun Admin Dinas melalui tombol 'Buat Akun'.");
    }

    public function edit($id)
    {
        abort_unless($this->canManageAgencyProfile((int) $id), 403, 'Profil Dinas hanya dapat dikelola oleh Admin Dinas Utama atau Super Admin.');
        $agency = AgencyProfile::with('units')->findOrFail($id);

        return view('admin.agencies.edit', compact('agency'));
    }

    public function update(Request $request, $id)
    {
        abort_unless($this->canManageAgencyProfile((int) $id), 403, 'Profil Dinas hanya dapat dikelola oleh Admin Dinas Utama atau Super Admin.');
        $agency = AgencyProfile::findOrFail($id);

        $request->validate([
            'agency_name' => 'required|string|max:255',
            'government_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:agency_profiles,email,'.$agency->id,
            'phone' => 'nullable|string|max:50',
            'address' => 'required|string',
            'signee_name' => 'nullable|string|max:255',
            'signee_nip' => 'nullable|string|max:50',
            'signee_position' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'city' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $data = [
            'government_name' => $request->government_name ?? $agency->government_name,
            'agency_name' => $request->agency_name,
            'email' => strtolower(trim($request->email)),
            'phone' => $request->phone,
            'address' => $request->address,
            'signee_name' => $request->signee_name ?? $agency->signee_name ?? 'Kepala Dinas',
            'signee_nip' => $request->signee_nip ?? $agency->signee_nip ?? '-',
            'signee_position' => $request->signee_position ?? $agency->signee_position ?? 'Kepala Dinas',
            'website' => $request->website,
            'city' => $request->city ?? $agency->city,
        ];

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $cleanName = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $request->agency_name ?? 'agency'));
            $filename = $cleanName.'_'.time().'.'.SafeUpload::extension($file, ['jpg', 'jpeg', 'png', 'webp'], 'png');
            $targetDir = public_path('images/logos');
            if (! File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            $data['logo'] = 'images/logos/'.$filename;
        }

        $agency->update($data);

        AuditLog::record('AGENCY_UPDATE', 'AgencyProfile', $agency->id, [
            'name' => $agency->agency_name,
        ]);

        return redirect()->route('admin.agencies.show', $agency->id)
            ->with('success', "Data Instansi '{$agency->agency_name}' berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $this->ensureSuperAdmin('Hanya Super Administrator yang dapat menghapus instansi.');
        $agency = AgencyProfile::with(['units'])->findOrFail($id);

        // 1. Proteksi Arsip: menghapus instansi ikut menghapus semua divisinya, dan applications.unit_id
        //    ON DELETE CASCADE menghapus seluruh pengajuan, logbook, nilai, serta sertifikat alumni.
        $historyCount = Application::whereIn('unit_id', $agency->units->pluck('id'))->count();

        if ($historyCount > 0) {
            return redirect()->back()->with('error', "Gagal menghapus: Instansi '{$agency->agency_name}' menyimpan {$historyCount} riwayat pengajuan magang (termasuk arsip alumni dan sertifikat) yang wajib dipertahankan.");
        }

        // 2. Proteksi Mentor dengan Bimbingan Aktif
        $activeMentorsCount = Placement::whereIn('mentor_id', User::where('agency_profile_id', $agency->id)->whereIn('role', ['mentor', 'pembimbing'])->pluck('id'))
            ->whereHas('application', function ($aq) {
                $aq->whereIn('status', Application::QUOTA_STATUSES);
            })->count();

        if ($activeMentorsCount > 0) {
            return redirect()->back()->with('error', "Gagal menghapus: Terdapat {$activeMentorsCount} peserta magang aktif yang sedang dibimbing oleh mentor dinas ini.");
        }

        // Akun admin dinas ikut terhapus bersama instansi: tolak bila ada akun Dilindungi di instansi ini.
        if (User::where('agency_profile_id', $agency->id)->where('is_protected', true)->exists()) {
            return redirect()->back()->with('error', "Gagal menghapus: Instansi '{$agency->agency_name}' memiliki akun yang ditandai Dilindungi. Lepas tandanya lebih dulu bila instansi ini memang perlu dihapus.");
        }

        $name = $agency->agency_name;

        \DB::transaction(function () use ($agency) {
            // Hapus unit kerja (sudah dipastikan tanpa riwayat pengajuan di atas)
            $agency->units()->delete();

            // Hapus akun admin dinas yang terafiliasi dengan instansi ini
            User::where('agency_profile_id', $agency->id)
                ->where('role', 'admin')
                ->delete();

            // Lepaskan relasi mentor non-aktif jika ada
            User::where('agency_profile_id', $agency->id)
                ->whereIn('role', ['mentor', 'pembimbing'])
                ->update(['agency_profile_id' => null]);

            // Hapus data instansi
            $agency->delete();
        });

        AuditLog::record('AGENCY_DELETE', 'AgencyProfile', $id, ['name' => $name]);

        return redirect()->route('admin.agencies.index')
            ->with('success', "Instansi '{$name}' dan akun admin dinasnya berhasil dihapus.");
    }

    /**
     * Buat Akun Admin Dinas untuk Instansi tertentu
     */
    public function createAccount(Request $request, $id)
    {
        $this->ensureSuperAdmin('Hanya Super Administrator yang dapat membuat akun Admin Dinas.');
        $agency = AgencyProfile::findOrFail($id);

        $existingAdmin = User::where('role', 'admin')
            ->where('agency_profile_id', $agency->id)
            ->first();

        if ($existingAdmin) {
            return redirect()->back()->with('error', "Instansi '{$agency->agency_name}' sudah memiliki akun Admin Dinas aktif ({$existingAdmin->email}).");
        }

        $cleanName = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $agency->agency_name ?: 'agency'));
        $defaultEmail = $agency->email ?: ('admin.'.$cleanName.'@surabaya.go.id');

        $email = $defaultEmail;
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = 'admin.'.$cleanName.$counter.'@surabaya.go.id';
            $counter++;
        }

        $user = User::create([
            'name' => 'Admin '.$agency->agency_name,
            'email' => $email,
            'password' => Hash::make(Str::random(40)),
            'role' => 'admin',
            'agency_profile_id' => $agency->id,
            'email_verified_at' => now(),
        ]);
        // Password sementara acak; ditampilkan sekali di modal kredensial di bawah.
        $password = $user->issueTemporaryPassword();

        AuditLog::record('AGENCY_ACCOUNT_CREATE', 'User', $user->id, [
            'agency_name' => $agency->agency_name,
            'email' => $email,
        ]);

        session()->flash('new_agency_credential', [
            'agency_name' => $agency->agency_name,
            'name' => $user->name,
            'user_id' => $user->id,
            'email' => $email,
            'password' => $password,
            'login_url' => url('/login'),
        ]);

        return redirect()->route('admin.agencies.index')
            ->with('success', "Akun Admin Dinas untuk '{$agency->agency_name}' berhasil dibuat! Email: {$email} | Password: {$password}");
    }

    /**
     * Admin Dinas Utama (tanpa bidang) boleh mengubah profil dinasnya sendiri; Admin Bidang tidak,
     * sama seperti aturan di AgencyProfileController.
     */
    private function canManageAgencyProfile(int $agencyId): bool
    {
        if ($this->currentUserIsSuperAdmin()) {
            return true;
        }

        $user = Auth::user();

        return $user->unit_id === null && (int) $user->agency_profile_id === $agencyId;
    }
}
