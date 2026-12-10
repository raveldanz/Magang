<?php

namespace App\Http\Controllers\University;

use App\Enums\AccountStatus;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\User;
use App\Rules\EducationEmail;
use App\Services\AdvisorApprovalService;
use App\Services\UniversityResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LecturerController extends Controller
{
    /**
     * Menampilkan daftar dosen pembimbing lapangan kampus (Tenant Scoped per Universitas)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $universityId = $user->university_id;
        $university = $universityId
            ? University::find($universityId)
            : University::where('name', $user->university)->orWhere('code', $user->university)->first();
        $univName = $university?->name ?? $user->university;

        $query = User::whereIn('role', ['dosen', 'academic_advisor'])
            ->where(function ($q) use ($universityId, $univName) {
                if ($universityId) {
                    $q->where('university_id', $universityId);
                } elseif ($univName) {
                    $q->where('university', $univName);
                }
            })
            ->with(['academicPlacements.application.user', 'academicPlacements.finalreport', 'academicPlacements.evaluation']);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('name', $like, "%{$search}%")
                    ->orWhere('email', $like, "%{$search}%");
            });
        }

        $lecturers = $query->orderBy('name', 'asc')->get();

        // Hitung statistik ringkasan
        $totalLecturers = $lecturers->count();
        $totalActiveStudents = 0;
        $totalCompletedStudents = 0;

        foreach ($lecturers as $lecturer) {
            $activeCount = $lecturer->academicPlacements->filter(function ($p) {
                $status = optional($p->application)->status;
                $val = $status instanceof ApplicationStatus ? $status->value : (string) $status;

                return in_array($val, ['active', 'accepted']);
            })->count();

            $completedCount = $lecturer->academicPlacements->filter(function ($p) {
                $status = optional($p->application)->status;
                $val = $status instanceof ApplicationStatus ? $status->value : (string) $status;

                return $val === 'completed';
            })->count();

            $lecturer->active_students_count = $activeCount;
            $lecturer->completed_students_count = $completedCount;
            $lecturer->total_students_count = $activeCount + $completedCount;

            $totalActiveStudents += $activeCount;
            $totalCompletedStudents += $completedCount;
        }

        $stats = [
            'total_lecturers' => $totalLecturers,
            'total_active_students' => $totalActiveStudents,
            'total_completed_students' => $totalCompletedStudents,
            'total_assigned_students' => $totalActiveStudents + $totalCompletedStudents,
        ];

        // Pembimbing yang mendaftar sendiri dan menunggu persetujuan Admin Kampus/Sekolah
        $pendingLecturers = $lecturers->filter(fn (User $lecturer) => $lecturer->isPendingApproval())->values();

        return view('university.lecturers.index', compact(
            'user',
            'university',
            'univName',
            'lecturers',
            'pendingLecturers',
            'stats'
        ));
    }

    /**
     * Tambah Dosen Pembimbing Baru oleh Admin Kampus
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $universityId = $user->university_id;
        $university = $universityId
            ? University::find($universityId)
            : University::where('name', $user->university)->orWhere('code', $user->university)->first();
        $univName = $university?->name ?? $user->university ?? 'Kampus/Sekolah';

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', 'unique:users,email', new EducationEmail('dosen')],
            'nidn' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Nama lengkap beserta gelar pembimbing wajib diisi.',
            'email.required' => 'Email resmi pembimbing wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di dalam sistem.',
        ]);

        $dosenName = trim($request->name);
        if ($request->filled('nidn') && ! str_contains($dosenName, 'NIDN')) {
            $dosenName .= ' (NIDN: '.trim($request->nidn).')';
        }

        $lecturer = User::create([
            'name' => $dosenName,
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make(Str::random(40)),
            'role' => 'dosen',
            'university_id' => $universityId,
            'university' => $univName,
            'email_verified_at' => now(),
        ]);
        $this->issueTemporaryPasswordFor($lecturer);

        return redirect()->route('university.lecturers.index')
            ->with('success', "Pembimbing Baru '{$lecturer->name}' berhasil ditambahkan ke daftar pembimbing kampus!");
    }

    /**
     * Update Data Dosen Pembimbing oleh Admin Kampus
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $universityId = $user->university_id;
        $university = $universityId
            ? University::find($universityId)
            : University::where('name', $user->university)->orWhere('code', $user->university)->first();
        $univName = $university?->name ?? $user->university;

        $lecturer = User::whereIn('role', ['dosen', 'academic_advisor'])->findOrFail($id);

        // Tenant Scoping Authorization Check (kunci: university_id, bukan nama kampus yang bisa diubah)
        $isSameUniv = app(UniversityResolver::class)->belongsTo($lecturer, $university);

        if (! $isSameUniv) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit data pembimbing kampus lain.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$lecturer->id,
            'nidn' => 'nullable|string|max:50',
            'status' => ['nullable', 'string', Rule::in(AccountStatus::values())],
        ], [
            'name.required' => 'Nama lengkap pembimbing wajib diisi.',
            'email.required' => 'Email resmi pembimbing wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
        ]);

        $dosenName = trim($request->name);
        if ($request->filled('nidn') && ! str_contains($dosenName, 'NIDN')) {
            $dosenName .= ' (NIDN: '.trim($request->nidn).')';
        }

        $lecturer->update([
            'name' => $dosenName,
            'email' => strtolower(trim($request->email)),
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('university.lecturers.index')
            ->with('success', "Data dan Status Pembimbing '{$dosenName}' berhasil diperbarui!");
    }

    /**
     * Reset password dosen ke default ('password')
     */
    public function resetPassword(Request $request, $id)
    {
        $user = Auth::user();
        $universityId = $user->university_id;
        $university = $universityId
            ? University::find($universityId)
            : University::where('name', $user->university)->orWhere('code', $user->university)->first();
        $univName = $university?->name ?? $user->university;

        $lecturer = User::whereIn('role', ['dosen', 'academic_advisor'])->findOrFail($id);

        // Tenant Scoping Authorization Check (kunci: university_id, bukan nama kampus yang bisa diubah)
        $isSameUniv = app(UniversityResolver::class)->belongsTo($lecturer, $university);

        if (! $isSameUniv) {
            abort(403, 'Anda tidak memiliki hak akses untuk mereset password pembimbing kampus lain.');
        }

        $this->issueTemporaryPasswordFor($lecturer);

        return redirect()->route('university.lecturers.index')
            ->with('success', "Password untuk Pembimbing '{$lecturer->name}' ({$lecturer->email}) berhasil direset. Password sementara ditampilkan sekali di layar ini.");
    }

    /**
     * Setujui akun Pembimbing yang mendaftar sendiri (status Menunggu Persetujuan → Aktif).
     */
    public function approve($id, AdvisorApprovalService $approvals)
    {
        $lecturer = User::whereIn('role', User::ADVISOR_ROLES)->findOrFail($id);

        abort_unless($approvals->canApprove(Auth::user(), $lecturer), 403, 'Anda tidak memiliki hak akses untuk menyetujui pembimbing dari institusi lain.');

        if (! $lecturer->isPendingApproval()) {
            return redirect()->route('university.lecturers.index')
                ->with('success', "Akun '{$lecturer->name}' sudah aktif sebelumnya.");
        }

        $approvals->approve(Auth::user(), $lecturer);

        return redirect()->route('university.lecturers.index')
            ->with('success', "Akun pembimbing '{$lecturer->name}' disetujui. Peserta magang kini dapat memilihnya sebagai pembimbing.");
    }

    /**
     * Hapus Dosen Pembimbing oleh Admin Kampus
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $universityId = $user->university_id;
        $university = $universityId
            ? University::find($universityId)
            : University::where('name', $user->university)->orWhere('code', $user->university)->first();
        $univName = $university?->name ?? $user->university;

        $lecturer = User::whereIn('role', ['dosen', 'academic_advisor'])->findOrFail($id);

        // Tenant Scoping Authorization Check (kunci: university_id, bukan nama kampus yang bisa diubah)
        $isSameUniv = app(UniversityResolver::class)->belongsTo($lecturer, $university);

        if (! $isSameUniv) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus pembimbing kampus lain.');
        }

        if ($lecturer->is_protected) {
            return redirect()->route('university.lecturers.index')
                ->with('error', "Pembimbing '{$lecturer->name}' ditandai Dilindungi oleh Super Admin sehingga tidak dapat dihapus.");
        }

        // Periksa riwayat bimbingan (aktif maupun alumni): placements.academic_advisor_id ON DELETE SET NULL
        // akan mengosongkan nama DPL pada arsip nilai & sertifikat alumni.
        $historyCount = $lecturer->academicPlacements()->count();

        if ($historyCount > 0) {
            return redirect()->route('university.lecturers.index')
                ->with('error', "Pembimbing '{$lecturer->name}' tidak dapat dihapus karena tercatat membimbing {$historyCount} peserta magang (termasuk arsip alumni). Ubah status pembimbing menjadi Nonaktif untuk mencabut aksesnya.");
        }

        $lecturerName = $lecturer->name;
        $lecturer->delete();

        return redirect()->route('university.lecturers.index')
            ->with('success', "Pembimbing '{$lecturerName}' berhasil dihapus dari daftar kampus.");
    }
}
