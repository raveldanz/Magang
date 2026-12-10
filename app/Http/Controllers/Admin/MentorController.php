<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\AuditLog;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\User;
use App\Services\Accounts\AccountSafety;
use App\Services\Accounts\SupervisionTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MentorController extends Controller
{
    /**
     * Manajemen Mentor Lapangan Internal Dinas
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $agencyId = $isSuperAdmin ? $request->agency_id : $user->agency_profile_id;

        $query = User::whereIn('role', ['mentor', 'pembimbing'])->with(['agencyProfile', 'unit']);

        if ($agencyId) {
            $query->where('agency_profile_id', $agencyId);
        }

        // Isolasi Bidang: Admin bidang otomatis hanya melihat mentor di bidangnya
        if (! $isSuperAdmin && $user->unit_id) {
            $query->where('unit_id', $user->unit_id);
        } elseif ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $like = \DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('name', $like, "%{$search}%")
                    ->orWhere('email', $like, "%{$search}%");
            });
        }

        $mentors = $query->orderBy('name')->get();

        // Hitung jumlah bimbingan seluruh mentor dalam satu query (sebelumnya 2 query per mentor)
        $mentorIds = $mentors->pluck('id');
        $placements = Placement::query()
            ->where(fn ($q) => $q->whereIn('mentor_id', $mentorIds)->orWhereIn('pembimbing_id', $mentorIds))
            ->with(['application:id,status', 'finalreport:id,placement_id,status'])
            ->get(['id', 'application_id', 'mentor_id', 'pembimbing_id']);

        $mentors->each(function ($m) use ($placements) {
            $own = $placements->filter(fn ($p) => (int) $p->mentor_id === (int) $m->id || (int) $p->pembimbing_id === (int) $m->id);
            $m->active_students_count = $own->filter(fn ($p) => in_array($p->application?->statusValue(), ['accepted', 'active'], true))->count();
            $m->completed_students_count = $own->filter(fn ($p) => $p->application?->statusValue() === 'completed' || $p->finalreport?->status === 'approved')->count();
        });

        $agencies = AgencyProfile::all();
        $currentAgency = $agencyId ? AgencyProfile::find($agencyId) : null;
        $units = (! $isSuperAdmin && $user->unit_id)
            ? Unit::where('id', $user->unit_id)->get()
            : Unit::when($agencyId, fn ($q) => $q->where('agency_profile_id', $agencyId))->orderBy('name')->get();

        return view('admin.mentors.index', compact('mentors', 'agencies', 'currentAgency', 'units', 'isSuperAdmin', 'agencyId'));
    }

    public function show($id)
    {
        return redirect()->route('admin.mentors.edit', $id);
    }

    public function create()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $agencies = AgencyProfile::all();
        $currentAgency = $user->agency_profile_id ? AgencyProfile::find($user->agency_profile_id) : AgencyProfile::first();
        $units = (! $isSuperAdmin && $user->unit_id)
            ? Unit::where('id', $user->unit_id)->get()
            : Unit::when($currentAgency, fn ($q) => $q->where('agency_profile_id', $currentAgency->id))->orderBy('name')->get();

        return view('admin.mentors.create', compact('agencies', 'currentAgency', 'units', 'isSuperAdmin'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $agencyId = $isSuperAdmin ? ($request->agency_profile_id ?: AgencyProfile::first()?->id) : $user->agency_profile_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'agency_profile_id' => $isSuperAdmin ? 'nullable|exists:agency_profiles,id' : 'nullable',
            'unit_id' => 'nullable|exists:units,id',
            'status' => ['nullable', 'string', Rule::in(AccountStatus::values())],
        ]);

        $assignedUnitId = (! $isSuperAdmin && $user->unit_id) ? $user->unit_id : $request->unit_id;

        $mentor = User::create([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make(Str::random(40)),
            'role' => 'mentor',
            'agency_profile_id' => $agencyId,
            'unit_id' => $assignedUnitId,
            'status' => $request->status ?? 'active',
            'email_verified_at' => now(),
        ]);
        $this->issueTemporaryPasswordFor($mentor);

        AuditLog::record('MENTOR_CREATE', 'User', $mentor->id, [
            'name' => $mentor->name,
            'agency_id' => $agencyId,
            'unit_id' => $request->unit_id,
        ]);

        return redirect()->route('admin.mentors.index')->with('success', "Mentor Lapangan '{$mentor->name}' berhasil didaftarkan pada bidang yang dipilih!");
    }

    public function edit($id)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $mentor = User::whereIn('role', ['mentor', 'pembimbing'])->with('unit')->findOrFail($id);

        if (! $isSuperAdmin && $mentor->agency_profile_id !== $user->agency_profile_id) {
            abort(403, 'Anda tidak memiliki hak akses mengedit mentor dinas lain.');
        }

        if (! $isSuperAdmin && $user->unit_id && $mentor->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses mengedit mentor bidang lain.');
        }

        $agencies = AgencyProfile::all();
        $currentAgency = $mentor->agency_profile_id ? AgencyProfile::find($mentor->agency_profile_id) : AgencyProfile::first();
        $units = (! $isSuperAdmin && $user->unit_id)
            ? Unit::where('id', $user->unit_id)->get()
            : Unit::when($currentAgency, fn ($q) => $q->where('agency_profile_id', $currentAgency->id))->orderBy('name')->get();

        $transfer = app(SupervisionTransfer::class);
        $runningPlacements = $transfer->runningPlacements($mentor);
        $transferCandidates = $runningPlacements->isNotEmpty() ? $transfer->candidates($mentor, $user) : collect();

        return view('admin.mentors.edit', compact('mentor', 'agencies', 'currentAgency', 'units', 'isSuperAdmin', 'runningPlacements', 'transferCandidates'));
    }

    /**
     * Pindahkan semua peserta yang masih berjalan ke mentor lain (mentor pindah tugas, pensiun, atau cuti).
     */
    public function transferStudents(Request $request, $id)
    {
        $user = Auth::user();
        $mentor = User::whereIn('role', ['mentor', 'pembimbing'])->findOrFail($id);

        if (! $user->isSuperAdmin() && $mentor->agency_profile_id !== $user->agency_profile_id) {
            abort(403, 'Anda tidak memiliki hak akses memindahkan peserta mentor dinas lain.');
        }
        if (! $user->isSuperAdmin() && $user->unit_id && $mentor->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses memindahkan peserta mentor bidang lain.');
        }

        $request->validate(['target_mentor_id' => ['required', 'integer']], [
            'target_mentor_id.required' => 'Pilih mentor tujuan.',
        ]);
        $target = User::findOrFail((int) $request->input('target_mentor_id'));

        try {
            $moved = app(SupervisionTransfer::class)->transfer($mentor, $target, $user);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.mentors.edit', $mentor->id)->with('success', $moved > 0
            ? "{$moved} peserta dipindahkan dari {$mentor->name} ke {$target->name}. Riwayat peserta yang sudah selesai tetap atas nama {$mentor->name}."
            : 'Tidak ada peserta berjalan yang perlu dipindahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $mentor = User::whereIn('role', ['mentor', 'pembimbing'])->findOrFail($id);

        if (! $isSuperAdmin && $mentor->agency_profile_id !== $user->agency_profile_id) {
            abort(403, 'Anda tidak memiliki hak akses mengedit mentor dinas lain.');
        }

        if (! $isSuperAdmin && $user->unit_id && $mentor->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses mengedit mentor bidang lain.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$mentor->id,
            'agency_profile_id' => $isSuperAdmin ? 'nullable|exists:agency_profiles,id' : 'nullable',
            'unit_id' => 'nullable|exists:units,id',
            'status' => ['nullable', 'string', Rule::in(AccountStatus::values())],
        ]);

        $assignedUnitId = (! $isSuperAdmin && $user->unit_id) ? $user->unit_id : $request->unit_id;

        $mentor->update([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'agency_profile_id' => $isSuperAdmin ? ($request->agency_profile_id ?: $mentor->agency_profile_id) : $mentor->agency_profile_id,
            'unit_id' => $assignedUnitId,
            'status' => $request->status ?? 'active',
        ]);

        AuditLog::record('MENTOR_UPDATE', 'User', $mentor->id, [
            'name' => $mentor->name,
            'unit_id' => $request->unit_id,
        ]);

        return redirect()->route('admin.mentors.index')->with('success', "Data Mentor Lapangan '{$mentor->name}' berhasil diperbarui!");
    }

    public function resetPassword($id)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $mentor = User::whereIn('role', ['mentor', 'pembimbing'])->findOrFail($id);

        if (! $isSuperAdmin && $mentor->agency_profile_id !== $user->agency_profile_id) {
            abort(403, 'Anda tidak memiliki hak akses mereset password mentor dinas lain.');
        }

        if (! $isSuperAdmin && $user->unit_id && $mentor->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses mereset password mentor bidang lain.');
        }

        $this->issueTemporaryPasswordFor($mentor);

        AuditLog::record('MENTOR_PASSWORD_RESET', 'User', $mentor->id, [
            'name' => $mentor->name,
        ]);

        return redirect()->back()->with('success', "Password mentor '{$mentor->name}' berhasil direset. Password sementara ditampilkan sekali di layar ini.");
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $mentor = User::whereIn('role', ['mentor', 'pembimbing'])->findOrFail($id);

        if (! $isSuperAdmin && $mentor->agency_profile_id !== $user->agency_profile_id) {
            abort(403, 'Anda tidak memiliki hak akses menghapus mentor dinas lain.');
        }

        if (! $isSuperAdmin && $user->unit_id && $mentor->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses menghapus mentor bidang lain.');
        }

        if ($blocked = app(AccountSafety::class)->deleteBlockReason($mentor, $user)) {
            return redirect()->back()->with('error', $blocked);
        }

        // Cek riwayat bimbingan (aktif maupun alumni): placements.mentor_id ON DELETE SET NULL
        // akan mengosongkan nama mentor pada arsip logbook, nilai, dan sertifikat alumni.
        $historyCount = Placement::where(function ($q) use ($mentor) {
            $q->where('mentor_id', $mentor->id)->orWhere('pembimbing_id', $mentor->id);
        })->count();

        if ($historyCount > 0) {
            return redirect()->back()->with('error', "Gagal menghapus: Mentor '{$mentor->name}' tercatat membimbing {$historyCount} peserta magang (termasuk arsip alumni). Ubah status akun menjadi Nonaktif untuk mencabut aksesnya.");
        }

        $name = $mentor->name;
        $mentor->delete();

        AuditLog::record('MENTOR_DELETE', 'User', $id, ['name' => $name]);

        return redirect()->back()->with('success', "Mentor '{$name}' berhasil dihapus dari sistem.");
    }
}
