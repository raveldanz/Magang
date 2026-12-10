<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Rules\EducationEmail;
use App\Services\Accounts\AccountSafety;
use App\Services\AdvisorApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Role yang terikat ke instansi (agency_profile_id). Admin Dinas hanya boleh
     * mengelola akun dengan role ini jika berada di instansinya sendiri.
     */
    private const AGENCY_SCOPED_ROLES = ['admin', 'supervisor', 'mentor', 'pembimbing'];

    /**
     * Role pihak kampus. Hanya Super Admin yang boleh membuat/mengubah/mereset akun ini
     * (akun dosen dapat memberi nilai akademik & menyetujui logbook/laporan mahasiswa).
     */
    private const CAMPUS_ROLES = ['dosen', 'academic_advisor', 'universitas'];

    /**
     * Apakah pengguna aktif boleh mengelola (edit/reset/hapus) akun $target?
     * - Super Admin: boleh semua.
     * - Admin Dinas: tidak boleh menyentuh Super Admin / Admin Sistem, dan untuk
     *   akun Admin/Mentor hanya yang berada di instansinya sendiri.
     */
    private function canManageUser(User $target): bool
    {
        $current = Auth::user();

        if ($this->currentUserIsSuperAdmin($current)) {
            return true;
        }

        if ($target->isSuperAdmin()) {
            return false;
        }

        // Akun Atasan (Supervisor) adalah pengesah akhir Double ACC. Bila Admin Dinas/Bidang bisa mereset
        // password, mengubah peran, atau menghapusnya, pengesahan itu bisa dilompati. Hanya Super Admin.
        if ($target->role === 'supervisor') {
            return false;
        }

        // Akun pihak kampus (dosen/DPL & admin universitas) hanya dikelola Super Admin
        if (in_array($target->role, self::CAMPUS_ROLES, true)) {
            return false;
        }

        // Isolasi Admin Bidang: Admin Bidang hanya boleh mengelola akun di bidangnya sendiri
        if ($current->unit_id) {
            // Akun staf tanpa bidang (unit_id null) dianggap di luar bidang Admin Bidang
            if ($target->role !== 'mahasiswa' && (int) $target->unit_id !== (int) $current->unit_id) {
                return false;
            }
            if ($target->role === 'admin' && (int) $target->id !== (int) $current->id) {
                return false;
            }
        }

        if (in_array($target->role, self::AGENCY_SCOPED_ROLES, true)) {
            return $current->agency_profile_id !== null
                && (int) $target->agency_profile_id === (int) $current->agency_profile_id;
        }

        // Mahasiswa tidak punya agency_profile_id: hanya boleh dikelola Admin Dinas yang menerima
        // pengajuannya (unit di instansinya), atau Admin Bidang untuk unit bidangnya sendiri.
        if ($target->role === 'mahasiswa') {
            return $this->studentAppliedToCurrentAdminScope($target, $current);
        }

        // Role lain yang tidak dikenali: tolak (default-deny).
        return false;
    }

    private function studentAppliedToCurrentAdminScope(User $student, User $current): bool
    {
        if ($current->agency_profile_id === null) {
            return false;
        }

        return Application::where('user_id', $student->id)
            ->whereHas('unit', function ($q) use ($current) {
                $q->where('agency_profile_id', $current->agency_profile_id);
                if ($current->unit_id) {
                    $q->whereKey($current->unit_id);
                }
            })
            ->exists();
    }

    private function authorizeManageUser(User $target): void
    {
        abort_unless(
            $this->canManageUser($target),
            403,
            'Anda tidak memiliki hak akses untuk mengelola akun ini. Admin Dinas hanya dapat mengelola akun di instansinya sendiri.'
        );
    }

    /**
     * Master Data Seluruh Pengguna Sistem SIP-MAGANG (Multi-Role)
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $isSuperAdmin = $currentUser->isSuperAdmin();

        $query = User::with(['agencyProfile', 'university', 'studentProfile', 'unit']);

        // Isolasi Bidang & Multi-Tenant
        // Daftar mengikuti wewenang canManageUser(): staf instansi/bidang sendiri (tanpa akun Supervisor, yang
        // hanya dikelola Super Admin) ditambah mahasiswa yang mengajukan ke instansi/bidang tersebut.
        if (! $isSuperAdmin && ($currentUser->unit_id || $currentUser->agency_profile_id)) {
            $query->where(function ($scope) use ($currentUser) {
                $scope->where(function ($staff) use ($currentUser) {
                    $staff->where('role', '!=', 'supervisor');
                    if ($currentUser->unit_id) {
                        $staff->where('unit_id', $currentUser->unit_id);
                    } else {
                        $staff->where('agency_profile_id', $currentUser->agency_profile_id);
                    }
                })->orWhere(function ($students) use ($currentUser) {
                    $students->where('role', 'mahasiswa')
                        ->whereHas('applications.unit', function ($unit) use ($currentUser) {
                            $unit->where('agency_profile_id', $currentUser->agency_profile_id);
                            if ($currentUser->unit_id) {
                                $unit->whereKey($currentUser->unit_id);
                            }
                        });
                });
            });
        }

        // Filter Role
        if ($request->filled('role')) {
            $roleFilter = $request->role;
            if ($roleFilter === 'mentor') {
                $query->whereIn('role', ['mentor', 'pembimbing']);
            } elseif ($roleFilter === 'dosen') {
                $query->whereIn('role', ['dosen', 'academic_advisor']);
            } else {
                $query->where('role', $roleFilter);
            }
        }

        // Filter status akun (mis. Pembimbing daftar mandiri yang Menunggu Persetujuan)
        $accountStatus = AccountStatus::tryFrom((string) $request->input('account_status'));
        if ($accountStatus === AccountStatus::ACTIVE) {
            $query->where(fn ($q) => $q->whereNull('status')->orWhere('status', AccountStatus::ACTIVE->value));
        } elseif ($accountStatus) {
            $query->where('status', $accountStatus->value);
        }

        // Filter akun penting (tanda Dilindungi)
        if ($request->boolean('dilindungi')) {
            $query->where('is_protected', true);
        }

        // Filter Unit / Bidang Dinas
        $selectedUnit = null;
        if ($request->filled('unit_id')) {
            $unitId = $request->unit_id;
            $selectedUnit = Unit::find($unitId);
            $query->where(function ($q) use ($unitId) {
                $q->where('unit_id', $unitId)
                    ->orWhereHas('applications', fn ($aq) => $aq->where('unit_id', $unitId));
            });
        }

        // Filter Instansi
        $selectedAgency = null;
        if ($request->filled('agency_id')) {
            $query->where('agency_profile_id', $request->agency_id);
            $selectedAgency = AgencyProfile::find($request->agency_id);
        }

        // Filter Universitas
        $selectedUniversity = null;
        if ($request->filled('university_id')) {
            $univId = $request->university_id;
            $univ = University::find($univId);
            $selectedUniversity = $univ;
            $univName = $univ?->name;
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

            $query->where(function ($q) use ($univId, $univName, $like) {
                $q->where('university_id', $univId);
                if ($univName) {
                    $q->orWhere('university', $like, "%{$univName}%")
                        ->orWhereHas('studentProfile', fn ($sp) => $sp->where('universitas', $like, "%{$univName}%"));
                }
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('name', $like, "%{$search}%")
                    ->orWhere('email', $like, "%{$search}%")
                    ->orWhereHas('studentProfile', fn ($sp) => $sp->where('nim', $like, "%{$search}%"));
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $agencies = AgencyProfile::all();
        $universities = University::listable()->get();
        $units = Unit::all();

        return view('admin.users.index', compact(
            'users',
            'agencies',
            'universities',
            'units',
            'isSuperAdmin',
            'currentUser',
            'selectedAgency',
            'selectedUniversity',
            'selectedUnit'
        ));
    }

    /**
     * Form Tambah User Baru
     */
    public function create(Request $request)
    {
        $agencies = AgencyProfile::all();
        $universities = University::whereKey($request->query('university_id'))->get();
        $returnTo = $this->safeReturnTo($request->query('return_to', url()->previous())) ?? route('admin.users.index');

        return view('admin.users.create', compact('agencies', 'universities', 'returnTo'));
    }

    /**
     * Simpan User Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', 'unique:users,email', new EducationEmail((string) $request->input('role'))],
            'role' => 'required|in:'.($this->currentUserIsSuperAdmin() ? 'admin,supervisor,mentor,dosen,universitas,mahasiswa,super_admin' : 'admin,mentor,mahasiswa'),
            'password' => 'nullable|string|min:6',
            'agency_profile_id' => 'nullable|exists:agency_profiles,id',
            'university_id' => 'nullable|exists:universities,id',
            'status' => ['nullable', 'string', Rule::in(AccountStatus::values())],
            'return_to' => 'nullable|string',
        ]);

        // Admin Dinas tidak boleh membuat/memindahkan akun Admin/Mentor/Supervisor ke instansi lain
        // (dan tidak boleh membuat Admin tanpa instansi = Admin Sistem / Super Admin).
        $agencyProfileId = in_array($request->role, ['admin', 'supervisor', 'mentor']) ? $request->agency_profile_id : null;
        if (! $this->currentUserIsSuperAdmin() && in_array($request->role, ['admin', 'supervisor', 'mentor'])) {
            $agencyProfileId = Auth::user()->agency_profile_id;
        }

        // Tanpa password dari form: pakai password sementara acak (bukan 'password' yang diketahui umum).
        $password = $request->filled('password') ? $request->password : Str::random(40);
        $assignedUnitId = (! $this->currentUserIsSuperAdmin() && Auth::user()->unit_id) ? Auth::user()->unit_id : null;

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($password),
            'role' => $request->role,
            'agency_profile_id' => $agencyProfileId,
            'unit_id' => $assignedUnitId,
            'university_id' => in_array($request->role, ['universitas', 'dosen', 'mahasiswa']) ? $request->university_id : null,
            'status' => $request->status ?? 'active',
            'email_verified_at' => now(),
        ]);

        if (! $request->filled('password')) {
            $this->issueTemporaryPasswordFor($user);
        }

        AuditLog::record('USER_CREATE', 'User', $user->id, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        $successMsg = "Akun '{$user->name}' ({$user->role}) berhasil dibuat!";

        // 1. Prioritas return_to dari halaman pemanggil
        $safeReturn = $this->safeReturnTo($request->return_to);
        if ($safeReturn && ! str_contains($safeReturn, 'users/create')) {
            return redirect($safeReturn)->with('success', $successMsg);
        }

        // 2. Fallback: Balik ke Instansi jika memiliki agency_profile_id
        if ($user->agency_profile_id) {
            return redirect()->route('admin.agencies.show', $user->agency_profile_id)->with('success', $successMsg);
        }

        // 3. Fallback: Balik ke Perguruan Tinggi jika memiliki university_id
        if ($user->university_id && in_array($user->role, ['universitas', 'dosen'])) {
            return redirect()->route('admin.universities.show', $user->university_id)->with('success', $successMsg);
        }

        // 4. Fallback: Halaman Master Pengguna
        return redirect()->route('admin.users.index')->with('success', $successMsg);
    }

    /**
     * Detail Pengguna (Redirect ke Form Edit)
     */
    public function show($id)
    {
        return redirect()->route('admin.users.edit', $id);
    }

    /**
     * Form Edit User
     */
    public function edit(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $this->authorizeManageUser($user);
        $agencies = AgencyProfile::all();
        $universities = University::whereKey(old('university_id', $user->university_id))->get();
        $returnTo = $this->safeReturnTo($request->query('return_to', url()->previous())) ?? route('admin.users.index');

        return view('admin.users.edit', compact('user', 'agencies', 'universities', 'returnTo'));
    }

    /**
     * Update Data User
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $this->authorizeManageUser($user);
        $isSuperAdmin = $this->currentUserIsSuperAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:'.($isSuperAdmin ? 'admin,supervisor,mentor,dosen,universitas,mahasiswa,super_admin' : 'admin,mentor,mahasiswa'),
            'agency_profile_id' => 'nullable|exists:agency_profiles,id',
            'university_id' => 'nullable|exists:universities,id',
            'status' => ['nullable', 'string', Rule::in(AccountStatus::values())],
            'password' => 'nullable|string|min:6',
            'return_to' => 'nullable|string',
        ]);

        // Admin Dinas tidak boleh membuat/memindahkan akun Admin/Mentor/Supervisor ke instansi lain
        // (dan tidak boleh membuat Admin tanpa instansi = Admin Sistem / Super Admin).
        $agencyProfileId = in_array($request->role, ['admin', 'supervisor', 'mentor']) ? $request->agency_profile_id : null;
        if (! $this->currentUserIsSuperAdmin() && in_array($request->role, ['admin', 'supervisor', 'mentor'])) {
            $agencyProfileId = Auth::user()->agency_profile_id;
        }

        $updateData = [
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'role' => $request->role,
            'agency_profile_id' => $agencyProfileId,
            'university_id' => in_array($request->role, ['universitas', 'dosen', 'mahasiswa']) ? $request->university_id : null,
            'status' => $request->status ?? 'active',
        ];

        if (! $isSuperAdmin && Auth::user()->unit_id) {
            $updateData['unit_id'] = Auth::user()->unit_id;
        }

        // Pengaman akun penting: diri sendiri, akun Dilindungi, Super Admin terakhir,
        // serta Admin Dinas/Atasan aktif terakhir per instansi.
        $blocked = app(AccountSafety::class)->changeBlockReason($user, Auth::user(), [
            'role' => $updateData['role'],
            'agency_profile_id' => $updateData['agency_profile_id'],
            'status' => $updateData['status'],
        ]);
        if ($blocked !== null) {
            return redirect()->back()->withInput()->with('error', $blocked);
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        AuditLog::record('USER_UPDATE', 'User', $user->id, [
            'name' => $user->name,
            'role' => $user->role,
        ]);

        $successMsg = "Data pengguna '{$user->name}' berhasil diperbarui!";

        // 1. Prioritas return_to dari halaman pemanggil
        $safeReturn = $this->safeReturnTo($request->return_to);
        if ($safeReturn && ! str_contains($safeReturn, 'users/'.$id.'/edit')) {
            return redirect($safeReturn)->with('success', $successMsg);
        }

        // 2. Fallback: Balik ke Instansi jika memiliki agency_profile_id
        if ($user->agency_profile_id) {
            return redirect()->route('admin.agencies.show', $user->agency_profile_id)->with('success', $successMsg);
        }

        // 3. Fallback: Balik ke Perguruan Tinggi jika memiliki university_id
        if ($user->university_id && in_array($user->role, ['universitas', 'dosen'])) {
            return redirect()->route('admin.universities.show', $user->university_id)->with('success', $successMsg);
        }

        // 4. Fallback: Halaman Master Pengguna
        return redirect()->route('admin.users.index')->with('success', $successMsg);
    }

    /**
     * Reset Password Akun ke password sementara acak (wajib diganti pemilik saat login).
     */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $this->authorizeManageUser($user);
        $this->issueTemporaryPasswordFor($user);

        AuditLog::record('USER_PASSWORD_RESET', 'User', $user->id, [
            'name' => $user->name,
            'email' => $user->email,
        ]);

        return redirect()->back()
            ->with('success', "Password untuk '{$user->name}' berhasil direset. Password sementara ditampilkan sekali di layar ini.");
    }

    /**
     * Setujui akun Pembimbing yang mendaftar sendiri (Super Admin; terutama sekolah tanpa Admin Sekolah).
     */
    public function approveAdvisor($id, AdvisorApprovalService $approvals)
    {
        $advisor = User::whereIn('role', User::ADVISOR_ROLES)->findOrFail($id);

        abort_unless($approvals->canApprove(Auth::user(), $advisor), 403, 'Hanya Super Admin yang dapat menyetujui akun pembimbing dari halaman ini.');

        if (! $advisor->isPendingApproval()) {
            return redirect()->back()->with('success', "Akun '{$advisor->name}' sudah aktif sebelumnya.");
        }

        $approvals->approve(Auth::user(), $advisor);

        return redirect()->back()
            ->with('success', "Akun pembimbing '{$advisor->name}' disetujui. Peserta magang kini dapat memilihnya sebagai pembimbing.");
    }

    /**
     * Reset Password Massal (Bulk Reset Password ke 'password')
     */
    public function bulkResetPassword(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'required|integer|exists:users,id',
        ]);

        $currentUser = Auth::user();
        $targetIds = array_unique($request->user_ids);

        // Filter keamanan: larang reset akun sendiri atau akun Super Admin lain
        $users = User::whereIn('id', $targetIds)
            ->where('id', '!=', $currentUser->id)
            ->where(function ($q) {
                $q->where('role', '!=', 'super_admin')
                    ->where(function ($sq) {
                        $sq->where('role', '!=', 'admin')
                            ->orWhereNotNull('agency_profile_id');
                    });
            })
            ->get();

        // Admin Dinas hanya boleh menyentuh akun yang berada dalam wewenangnya
        $users = $users->filter(fn (User $u) => $this->canManageUser($u))->values();

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada akun valid yang dapat direset.');
        }

        $resetCount = 0;
        $affectedNames = [];
        foreach ($users as $user) {
            $this->issueTemporaryPasswordFor($user);
            $resetCount++;
            $affectedNames[] = "{$user->name} ({$user->email})";
        }

        AuditLog::record('USER_BULK_PASSWORD_RESET', 'User', null, [
            'total_reset' => $resetCount,
            'affected_users' => array_slice($affectedNames, 0, 50),
        ]);

        return redirect()->back()
            ->with('success', "Berhasil mereset password untuk {$resetCount} akun pengguna. Password sementara masing-masing ditampilkan sekali di layar ini.");
    }

    /**
     * Hapus Satu Pengguna (Single Delete)
     */
    public function destroy(Request $request, $id)
    {
        $currentUser = Auth::user();
        $user = User::findOrFail($id);
        $this->authorizeManageUser($user);

        // Proteksi: diri sendiri, akun Dilindungi, Super Admin, serta Admin Dinas/Atasan aktif terakhir
        if ($blocked = app(AccountSafety::class)->deleteBlockReason($user, $currentUser)) {
            return redirect()->back()->with('error', $blocked);
        }

        // Proteksi: tidak bisa hapus Admin Sistem (admin tanpa agency_profile_id)
        if ($user->role === 'admin' && is_null($user->agency_profile_id)) {
            return redirect()->back()->with('error', 'Akun Admin Sistem tidak dapat dihapus melalui panel ini.');
        }

        // Proteksi arsip: akun dengan riwayat magang (pengajuan, bimbingan mentor/pembimbing/dosen) dipertahankan
        if ($user->hasInternshipHistory()) {
            return redirect()->back()->with('error', "Akun '{$user->name}' tidak dapat dihapus karena menyimpan riwayat magang (termasuk arsip alumni dan sertifikat). Ubah status akun menjadi Nonaktif untuk mencabut aksesnya.");
        }

        $deletedName = $user->name;
        $deletedEmail = $user->email;
        $deletedRole = $user->role;
        $agencyId = $user->agency_profile_id;
        $universityId = $user->university_id;

        AuditLog::record('USER_DELETE', 'User', $user->id, [
            'name' => $deletedName,
            'email' => $deletedEmail,
            'role' => $deletedRole,
        ]);

        $user->delete();

        $successMsg = "Akun '{$deletedName}' ({$deletedRole}) berhasil dihapus.";

        // Kembalikan ke halaman asal jika ada parameter return_to atau redirect back
        if ($safeReturn = $this->safeReturnTo($request->return_to)) {
            return redirect($safeReturn)->with('success', $successMsg);
        }

        return redirect()->back()->with('success', $successMsg);
    }

    /**
     * Hapus Pengguna Massal (Bulk Delete)
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'required|integer|exists:users,id',
        ]);

        $currentUser = Auth::user();
        $targetIds = array_unique($request->user_ids);

        // Filter keamanan: larang hapus akun sendiri atau akun Super Admin lain
        $users = User::whereIn('id', $targetIds)
            ->where('id', '!=', $currentUser->id)
            ->where(function ($q) {
                $q->where('role', '!=', 'super_admin')
                    ->where(function ($sq) {
                        $sq->where('role', '!=', 'admin')
                            ->orWhereNotNull('agency_profile_id');
                    });
            })
            ->get();

        // Admin Dinas hanya boleh menyentuh akun yang berada dalam wewenangnya
        $users = $users->filter(fn (User $u) => $this->canManageUser($u))->values();

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada akun yang diizinkan untuk dihapus (akun Super Admin dilindungi).');
        }

        $deletedCount = 0;
        $skippedCount = 0;
        $deletedNames = [];
        $skippedNames = [];

        $safety = app(AccountSafety::class);

        foreach ($users as $user) {
            // Proteksi akun penting: akun Dilindungi dan Admin Dinas/Atasan aktif terakhir dilewati
            if ($safety->deleteBlockReason($user, $currentUser) !== null) {
                $skippedCount++;
                $skippedNames[] = $user->name;

                continue;
            }

            // Proteksi arsip: akun dengan riwayat magang (pengajuan, bimbingan mentor/pembimbing/dosen) dilewati
            if ($user->hasInternshipHistory()) {
                $skippedCount++;
                $skippedNames[] = $user->name;

                continue;
            }

            $deletedNames[] = "{$user->name} ({$user->email})";
            $user->delete();
            $deletedCount++;
        }

        if ($deletedCount > 0) {
            AuditLog::record('USER_BULK_DELETE', 'User', null, [
                'total_deleted' => $deletedCount,
                'total_skipped' => $skippedCount,
                'deleted_users' => array_slice($deletedNames, 0, 50),
            ]);
        }

        $message = "Berhasil menghapus {$deletedCount} akun pengguna.";
        if ($skippedCount > 0) {
            $message .= " Namun {$skippedCount} akun dilewati karena dilindungi, merupakan akun kunci instansi, atau menyimpan riwayat magang (".implode(', ', array_slice($skippedNames, 0, 3)).').';

            return redirect()->back()->with('warning', $message);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Pasang atau lepas tanda Dilindungi. Hanya Super Admin.
     */
    public function toggleProtection(Request $request, $id)
    {
        $this->ensureSuperAdmin('Hanya Super Admin yang dapat mengubah tanda Dilindungi.');

        $user = User::findOrFail($id);
        $protect = ! $user->is_protected;
        $user->forceFill(['is_protected' => $protect])->save();

        AuditLog::record($protect ? 'USER_PROTECT' : 'USER_UNPROTECT', 'User', $user->id, [
            'name' => $user->name,
            'role' => $user->role,
        ]);

        $message = $protect
            ? "Akun '{$user->name}' sekarang Dilindungi: tidak bisa dihapus, diubah perannya, dipindah instansi, atau dinonaktifkan."
            : "Tanda Dilindungi pada akun '{$user->name}' dilepas.";

        if ($safeReturn = $this->safeReturnTo($request->return_to)) {
            return redirect($safeReturn)->with('success', $message);
        }

        return redirect()->back()->with('success', $message);
    }
}
