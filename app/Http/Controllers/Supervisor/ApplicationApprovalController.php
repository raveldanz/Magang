<?php

namespace App\Http\Controllers\Supervisor;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\LetterDecisionRequest;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\InternshipGroup;
use App\Models\Placement;
use App\Models\Unit;
use App\Services\Documents\LetterNumberAllocator;
use App\Support\EvaluationPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationApprovalController extends Controller
{
    /**
     * Kotak Masuk Persetujuan Pengajuan Magang (Double ACC)
     */
    public function index(Request $request)
    {
        // Sinkronkan seluruh pengajuan magang yang tanggal mulainya telah tiba ke ACTIVE (on-demand batch sync)
        Application::syncStartedApplications();

        $statusFilter = $request->query('status', 'waiting_approval');

        $query = Application::with([
            'user.studentProfile',
            'unit.agencyProfile',
            'placement.mentor',
            'placement.pembimbing',
            'group.applications.user.studentProfile',
        ]);

        // Tampilkan 1 baris per pengajuan: pengajuan kelompok diwakili ketua/baris utama kelompok agar tidak dobel
        $query->where(function ($q) {
            $q->whereNull('applications.group_id')
                ->orWhereRaw('applications.id = COALESCE(
                    (SELECT a_lead.id FROM applications a_lead WHERE a_lead.group_id = applications.group_id AND a_lead.role_in_group = \'leader\' ORDER BY a_lead.id ASC LIMIT 1),
                    (SELECT MIN(a_min.id) FROM applications a_min WHERE a_min.group_id = applications.group_id)
                )');
        });

        if ($statusFilter === 'waiting_approval') {
            $query->where('status', ApplicationStatus::WAITING_APPROVAL->value);
        } elseif ($statusFilter === 'approved') {
            $query->whereIn('status', [ApplicationStatus::ACCEPTED->value, ApplicationStatus::ACTIVE->value, ApplicationStatus::COMPLETED->value]);
        } elseif ($statusFilter === 'all') {
            // all
        } else {
            $query->where('status', $statusFilter);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->whereHas('user', function ($uq) use ($s, $like) {
                $uq->where('name', $like, "%{$s}%")
                    ->orWhereHas('studentProfile', fn ($sp) => $sp->where('universitas', $like, "%{$s}%")->orWhere('nim', $like, "%{$s}%"));
            });
        }

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }

        $applications = $query->latest()->paginate(10)->withQueryString();

        $dispusip = AgencyProfile::whereRaw('LOWER(agency_name) LIKE ?', ['%perpustakaan%'])->first() ?? AgencyProfile::first();
        $units = Unit::when($dispusip, fn ($q) => $q->where('agency_profile_id', $dispusip->id))
            ->orderBy('name')
            ->get();

        $waitingCount = Application::where('status', ApplicationStatus::WAITING_APPROVAL->value)->count();
        $approvedCount = Application::whereIn('status', [ApplicationStatus::ACCEPTED->value, ApplicationStatus::ACTIVE->value, ApplicationStatus::COMPLETED->value])->count();

        return view('supervisor.applications.index', compact(
            'applications',
            'statusFilter',
            'units',
            'waitingCount',
            'approvedCount'
        ));
    }

    /**
     * Pratinjau Detail Pengajuan Magang untuk Verifikasi Atasan
     */
    public function show($id)
    {
        $application = Application::with([
            'user.studentProfile',
            'unit.agencyProfile',
            'group.applications.user.studentProfile',
            'documents',
            'placement.mentor',
            'placement.pembimbing',
            'placement.academicAdvisor',
        ])->findOrFail($id);

        $this->ensureSupervisorAgencyScope($application->unit?->agency_profile_id);

        return view('supervisor.applications.show', compact('application'));
    }

    /**
     * Aksi ACC: Setujui & Terbitkan Surat Balasan Resmi
     */
    public function approve(LetterDecisionRequest $request, $id)
    {
        $application = Application::with(['unit', 'placement', 'user', 'group.applications'])->findOrFail($id);
        $user = Auth::user();

        $this->ensureSupervisorAgencyScope($application->unit?->agency_profile_id);

        $currentStatus = $application->statusValue();
        if (! in_array($currentStatus, ['pending', 'waiting_approval', 'accepted', 'active'], true)) {
            $eligibleGroupMember = $application->group?->applications
                ?->first(fn ($m) => in_array($m->statusValue(), ['pending', 'waiting_approval'], true));
            if ($eligibleGroupMember) {
                $application = Application::with(['unit', 'placement', 'user', 'group.applications'])->findOrFail($eligibleGroupMember->id);
            } else {
                return redirect()->back()->with('error', 'Gagal menyetujui pengajuan: Pengajuan berstatus ditolak atau mengundurkan diri tidak dapat disetujui sebelum pemohon mengajukan perbaikan berkas.');
            }
        }

        // Validasi ketersediaan kuota unit sebelum pengesahan akhir (ACC)
        $unit = $application->unit;
        if ($unit && (int) $unit->quota > 0) {
            $seatsNeeded = $application->group
                ? $application->group->applications()->whereIn('status', ['pending', 'waiting_approval'])->count()
                : (in_array($application->statusValue(), ['pending', 'waiting_approval'], true) ? 1 : 0);

            if ($seatsNeeded > 0) {
                $overlappingInterns = $unit->applications()
                    ->whereIn('status', ['accepted', 'active'])
                    ->when($application->start_date && $application->end_date, function ($query) use ($application) {
                        $query->where('start_date', '<=', $application->end_date)
                            ->where('end_date', '>=', $application->start_date);
                    })->count();

                if (($overlappingInterns + $seatsNeeded) > (int) $unit->quota) {
                    return redirect()->back()->with('error', "Gagal menyetujui pengajuan: Kuota unit kerja '{$unit->name}' tidak mencukupi pada periode tersebut (Kapasitas: {$unit->quota}, Terisi: {$overlappingInterns}, Dibutuhkan: {$seatsNeeded}).");
                }
            }
        }

        // Status baru: jika sudah melewati start_date, langsung 'active'; jika belum, 'accepted'
        $now = now()->toDateString();
        $group = $application->group_id ? InternshipGroup::find($application->group_id) : null;
        $effectiveStartDate = $application->start_date ?: ($group?->start_date ? $group->start_date->toDateString() : null);
        $effectiveEndDate = $application->end_date ?: ($group?->end_date ? $group->end_date->toDateString() : null);

        $newStatus = ($effectiveStartDate && $effectiveStartDate <= $now && (! $effectiveEndDate || $effectiveEndDate >= $now))
            ? ApplicationStatus::ACTIVE->value
            : ApplicationStatus::ACCEPTED->value;

        $year = date('Y');
        $paddedId = str_pad($application->id, 3, '0', STR_PAD_LEFT);
        $letterToken = $application->letter_token ?: Str::random(32);

        DB::transaction(function () use ($application, $newStatus, $request, $letterToken, $paddedId, $year, $user, $unit) {
            $group = $application->group()->lockForUpdate()->first();
            $application = Application::query()->lockForUpdate()->findOrFail($application->id);
            $application->setRelation('group', $group);
            $letterToken = $application->letter_token ?: $letterToken;
            $oldStatus = $application->status instanceof ApplicationStatus ? $application->status->value : (string) $application->status;

            $allocator = app(LetterNumberAllocator::class);
            $structured = $allocator->usesDispusipFormat($unit?->agency_profile_id);
            if ($structured) {
                [$number, $date] = $allocator->dispusipDetails($application, $request->validated('letter_sequence'), $request->validated('letter_date'), true);
            } else {
                $date = $group?->letter_date?->toDateString() ?: ($application->letter_date ?: now()->toDateString());
                $number = $group?->letter_number ?: ($application->letter_number ?: $allocator->resolve("500.12.1/{$paddedId}/436.7.14/{$year}", Carbon::parse($date)));
            }

            // Jika pengajuan kelompok, sinkronkan seluruh anggota kelompok yang tidak ditolak/mengundurkan diri bersama-sama
            if ($application->group_id) {
                if ($group) {
                    $group->update([
                        'status' => $newStatus,
                        'letter_number' => $number,
                        'letter_date' => $date,
                        'letter_token' => $group->letter_token ?: $letterToken,
                    ]);

                    // Ambil penempatan existing sebagai template mentor/dosen bila ada
                    $leadPlacement = Placement::where('application_id', $application->id)->first();
                    if (! $leadPlacement && $group->leader_user_id) {
                        $leaderApp = Application::where('group_id', $group->id)->where('role_in_group', 'leader')->first();
                        if ($leaderApp) {
                            $leadPlacement = Placement::where('application_id', $leaderApp->id)->first();
                        }
                    }
                    if (! $leadPlacement || ! $leadPlacement->mentor_id) {
                        $siblingWithMentor = Placement::whereHas('application', function ($q) use ($group) {
                            $q->where('group_id', $group->id);
                        })->whereNotNull('mentor_id')->first();
                        if ($siblingWithMentor) {
                            $leadPlacement = $siblingWithMentor;
                        }
                    }

                    $allGroupApps = Application::where('group_id', $group->id)
                        ->whereNotIn('status', ['rejected', 'resigned', 'completed'])
                        ->get();
                    foreach ($allGroupApps as $memberApp) {
                        $memberPaddedId = str_pad($memberApp->id, 3, '0', STR_PAD_LEFT);
                        $memberTargetStatus = ($memberApp->statusValue() === 'active') ? 'active' : $newStatus;
                        $keepIssued = $structured && $memberApp->letter_number && in_array($memberApp->statusValue(), ['accepted', 'active'], true);
                        $memberApp->update([
                            'status' => $memberTargetStatus,
                            'letter_number' => $keepIssued ? $memberApp->letter_number : $number,
                            'letter_date' => $keepIssued ? $memberApp->letter_date : $date,
                            'letter_token' => $memberApp->letter_token ?: Str::random(32),
                            'unit_id' => $memberApp->unit_id ?: $application->unit_id,
                            'start_date' => $memberApp->start_date ?: $application->start_date,
                            'end_date' => $memberApp->end_date ?: $application->end_date,
                            'rejection_note' => null,
                            'rejection_reason' => null,
                        ]);

                        $memberPlacement = Placement::where('application_id', $memberApp->id)->first();
                        $memberPlacementData = [
                            'certificate_hash' => $memberPlacement?->certificate_hash ?: Str::random(32),
                            'certificate_number' => $memberPlacement?->certificate_number ?: "SERT/{$memberPaddedId}/DISPUSIP-SBY/{$year}",
                        ];

                        $mentorId = $memberPlacement?->mentor_id ?: $leadPlacement?->mentor_id;
                        if ($mentorId) {
                            $memberPlacementData['mentor_id'] = $mentorId;
                            $memberPlacementData['pembimbing_id'] = $mentorId;
                        }

                        $advisorId = $leadPlacement?->academic_advisor_id;
                        if (EvaluationPolicy::dplEnabled() && $advisorId && ! $memberPlacement?->academic_advisor_id) {
                            $memberPlacementData['academic_advisor_id'] = $advisorId;
                        }

                        Placement::updateOrCreate(
                            ['application_id' => $memberApp->id],
                            $memberPlacementData
                        );
                    }
                }
            } else {
                // Pengajuan Individu
                $application->update([
                    'status' => $newStatus,
                    'letter_number' => $number,
                    'letter_date' => $date,
                    'letter_token' => $letterToken,
                    'rejection_note' => null,
                    'rejection_reason' => null,
                ]);

                // Pastikan Placement aktif dan memiliki nomor sertifikat & token verifikasi
                $existingPlacement = Placement::where('application_id', $application->id)->first();
                $placementData = [
                    'certificate_hash' => $existingPlacement?->certificate_hash ?: Str::random(32),
                    'certificate_number' => $existingPlacement?->certificate_number ?: "SERT/{$paddedId}/DISPUSIP-SBY/{$year}",
                ];

                Placement::updateOrCreate(
                    ['application_id' => $application->id],
                    $placementData
                );
            }

            // Audit Trail
            AuditLog::record('SUPERVISOR_APPLICATION_APPROVED', 'Application', $application->id, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'student_name' => $application->user?->name,
                'unit_name' => $application->unit?->name,
                'is_group' => (bool) $application->group_id,
                'group_id' => $application->group_id,
                'approved_by' => $user->name,
                'approved_by_id' => $user->id,
            ]);
        });

        $group = $application->group_id ? InternshipGroup::find($application->group_id) : null;
        $approvedCount = $group ? $group->applications()->whereNotIn('status', ['rejected', 'resigned'])->count() : 1;
        $successMsg = $group
            ? "Pengajuan magang kelompok '{$group->name}' sejumlah {$approvedCount} anggota berhasil disetujui dan Surat Balasan resmi telah diterbitkan!"
            : "Pengajuan magang atas nama {$application->user?->name} berhasil disetujui dan Surat Balasan resmi telah diterbitkan!";

        return redirect()->route('supervisor.applications.index')
            ->with('success', $successMsg);
    }

    /**
     * Aksi Revisi / Penolakan: Kembalikan Berkas ke Admin Dinas dengan Catatan Penolakan
     */
    public function revise(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required|string|min:5',
        ], [
            'notes.required' => 'Catatan penolakan wajib diisi agar Admin Dinas mengetahui alasannya.',
            'notes.min' => 'Catatan penolakan minimal 5 karakter.',
        ]);

        $application = Application::with(['user', 'unit'])->findOrFail($id);
        $user = Auth::user();

        $this->ensureSupervisorAgencyScope($application->unit?->agency_profile_id);

        $oldStatus = $application->status instanceof ApplicationStatus ? $application->status->value : (string) $application->status;

        // Penolakan Atasan hanya berlaku untuk pengajuan yang sedang menunggu pengesahannya. Tanpa penjaga ini,
        // permintaan langsung ke alamat ini bisa mengembalikan magang yang sudah aktif/selesai menjadi 'pending'.
        if ($oldStatus !== ApplicationStatus::WAITING_APPROVAL->value) {
            return redirect()->back()->with('error', 'Pengajuan ini tidak sedang menunggu pengesahan Atasan, sehingga tidak dapat ditolak dari halaman ini.');
        }

        $rejectionText = 'Catatan Penolakan Atasan: '.$request->notes;

        $application->update([
            'status' => ApplicationStatus::PENDING->value,
            'rejection_note' => $rejectionText,
            'rejection_reason' => $rejectionText,
        ]);

        if ($application->group_id) {
            $group = InternshipGroup::find($application->group_id);
            if ($group) {
                $shouldSyncSiblings = $request->boolean('sync_group', true);
                if ($shouldSyncSiblings) {
                    Application::where('group_id', $group->id)
                        ->where('id', '!=', $application->id)
                        ->whereIn('status', ['pending', 'waiting_approval'])
                        ->update([
                            'status' => ApplicationStatus::PENDING->value,
                            'rejection_note' => $rejectionText,
                            'rejection_reason' => $rejectionText,
                        ]);
                }

                $nonRejectedStatuses = Application::where('group_id', $group->id)
                    ->pluck('status')
                    ->map(fn ($s) => $s instanceof ApplicationStatus ? $s->value : (string) $s)
                    ->reject(fn ($s) => in_array($s, ['rejected', 'resigned'], true))
                    ->unique();
                if ($nonRejectedStatuses->contains('active')) {
                    $group->update(['status' => 'active']);
                } elseif ($nonRejectedStatuses->contains('accepted')) {
                    $group->update(['status' => 'accepted']);
                } elseif ($nonRejectedStatuses->contains('waiting_approval')) {
                    $group->update(['status' => 'waiting_approval']);
                } else {
                    $group->update([
                        'status' => 'pending',
                        'rejection_reason' => $rejectionText,
                    ]);
                }
            }
        }

        AuditLog::record('SUPERVISOR_APPLICATION_REVISED', 'Application', $application->id, [
            'old_status' => $oldStatus,
            'new_status' => ApplicationStatus::PENDING->value,
            'student_name' => $application->user?->name,
            'notes' => $request->notes,
            'revised_by' => $user->name,
            'revised_by_id' => $user->id,
        ]);

        return redirect()->route('supervisor.applications.index')
            ->with('success', "Pengajuan magang atas nama {$application->user?->name} telah ditolak dan dikembalikan ke Admin Dinas.");
    }
}
