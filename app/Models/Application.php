<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Services\UniversityResolver;
use App\Support\EvaluationPolicy;
use App\Support\FinalReportPolicy;
use App\Support\LogbookCompletionPolicy;
use App\Support\Setting;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Application extends Model
{
    protected $guarded = ['id'];

    /**
     * Token acak untuk QR verifikasi surat balasan (/verify-letter/{token}).
     * Dibuat otomatis bila masih kosong, agar QR tidak pernah berisi ID angka yang mudah ditebak.
     */
    public function ensureLetterToken(): string
    {
        if (empty($this->letter_token)) {
            // Atomic: hanya mengisi jika masih kosong, supaya dua cetak bersamaan
            // tidak saling menimpa token (QR yang sudah tercetak tetap valid).
            static::whereKey($this->getKey())
                ->where(fn ($q) => $q->whereNull('letter_token')->orWhere('letter_token', ''))
                ->update(['letter_token' => Str::random(32)]);

            $this->letter_token = static::whereKey($this->getKey())->value('letter_token');
            $this->syncOriginalAttribute('letter_token');
        }

        return $this->letter_token;
    }

    protected $casts = [
        'status' => ApplicationStatus::class,
        'completion_report_waived' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $application): void {
            if ($application->isDirty('status') && $application->status === ApplicationStatus::WAITING_APPROVAL
                && Auth::id() && $application->getConnection()->getSchemaBuilder()->hasColumn($application->getTable(), 'approval_referred_by')) {
                $application->approval_referred_by = Auth::id();
            }

            if (! $application->isDirty('status') || $application->status !== ApplicationStatus::COMPLETED) {
                return;
            }

            $waived = ! FinalReportPolicy::required($application->user);
            if ($waived !== (bool) $application->completion_report_waived
                && $application->getConnection()->getSchemaBuilder()->hasColumn($application->getTable(), 'completion_report_waived')) {
                $application->completion_report_waived = $waived;
            }
        });
    }

    protected $appends = [
        'is_active_internship',
        'is_eligible_for_logbook',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function studentProfile()
    {
        return $this->hasOneThrough(StudentProfile::class, User::class, 'id', 'user_id', 'user_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function documents()
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function placement()
    {
        return $this->hasOne(Placement::class);
    }

    public function group()
    {
        return $this->belongsTo(InternshipGroup::class, 'group_id');
    }

    public function isGroup(): bool
    {
        return ! is_null($this->group_id);
    }

    public function isLeader(): bool
    {
        return $this->role_in_group === 'leader';
    }

    public function isGroupLeader(): bool
    {
        return $this->isLeader();
    }

    public function isMember(): bool
    {
        return $this->role_in_group === 'member';
    }

    public function getAgencyProfileAttribute()
    {
        return $this->unit?->agencyProfile ?? AgencyProfile::first();
    }

    public function getRejectionReasonAttribute()
    {
        return $this->attributes['rejection_reason'] ?? $this->attributes['rejection_note'] ?? null;
    }

    /**
     * Backward-compatible accessor untuk lifecycle status
     * Menghilangkan virtual calculation di RAM dan merefleksikan status fisik database secara type-safe
     */
    public function getLifecycleStatusAttribute(): string
    {
        if ($this->status instanceof ApplicationStatus) {
            return strtoupper($this->status->value);
        }

        return strtoupper((string) ($this->status ?? 'PENDING'));
    }

    public function getIsActiveInternshipAttribute(): bool
    {
        return $this->status === ApplicationStatus::ACTIVE || $this->status === 'active';
    }

    public function getIsEligibleForLogbookAttribute(): bool
    {
        return $this->is_active_internship;
    }

    public function getHasApprovedReportAttribute(): bool
    {
        $placement = $this->placement;

        return (bool) ($placement && $placement->finalreport && strtolower($placement->finalreport->status ?? '') === 'approved');
    }

    public function completionReportRequired(): bool
    {
        if ($this->status === ApplicationStatus::COMPLETED) {
            return ! $this->completion_report_waived;
        }

        return FinalReportPolicy::required($this->user);
    }

    public function completionLogbookBlocker(?Placement $placement = null): ?string
    {
        return LogbookCompletionPolicy::blocker($this, $placement ?? $this->placement, $this->status === ApplicationStatus::COMPLETED);
    }

    public function getHasCompleteEvaluationAttribute(): bool
    {
        $eval = $this->placement?->evaluation;
        if (! $eval) {
            return false;
        }

        if ((float) ($eval->final_score ?? 0) > 0) {
            return true;
        }

        $hasMentor = ($eval->nilai_disiplin > 0 && $eval->nilai_kinerja > 0 && $eval->nilai_laporan > 0);
        $hasDosen = ($eval->nilai_dosen > 0 || $eval->nilai_akademik > 0 || ($eval->score_mastery > 0 && $eval->score_report > 0 && $eval->score_attitude > 0));

        $univ = $eval->getUniversity();
        if (! $univ && $this->user) {
            $univ = app(UniversityResolver::class)->forUser($this->user);
        }
        $policy = EvaluationPolicy::for($univ, $this->placement);
        $scheme = $policy->scheme;
        $weightMentor = $policy->weightMentor;
        $weightLecturer = $policy->weightLecturer;

        if ($scheme === 'mentor_only' || $weightLecturer === 0) {
            return $hasMentor;
        }
        if ($weightMentor === 0) {
            return $hasDosen;
        }

        return ($hasMentor && $hasDosen) || $eval->is_complete;
    }

    /**
     * Magang berstatus ACTIVE yang tanggal selesainya sudah lewat namun belum dinyatakan lulus
     * (laporan akhir / nilai belum lengkap). Status tetap ACTIVE agar mahasiswa masih bisa melengkapi.
     */
    public function isPastEndDate(): bool
    {
        return $this->statusValue() === ApplicationStatus::ACTIVE->value
            && $this->end_date
            && \Illuminate\Support\Carbon::parse($this->end_date)->endOfDay()->isPast();
    }

    /** Jumlah hari sejak tanggal selesai magang (0 bila belum lewat). */
    public function daysPastEndDate(): int
    {
        if (! $this->isPastEndDate()) {
            return 0;
        }

        return (int) \Illuminate\Support\Carbon::parse($this->end_date)->startOfDay()->diffInDays(\Illuminate\Support\Carbon::today());
    }

    /**
     * Memeriksa dan melakukan transisi otomatis dari ACCEPTED ke ACTIVE secara on-demand
     * jika tanggal mulai magang telah tiba (start_date <= today).
     * Mencegah mahasiswa terblokir dari pengisian logbook akibat scheduler server belum berjalan.
     * Menggunakan engine terpadu autoActivateIfStarted() agar seluruh anggota kelompok ikut aktif serentak.
     */
    public function checkAndSyncActiveStatus(): bool
    {
        return $this->autoActivateIfStarted();
    }

    /**
     * Certificate Gate: daftar syarat penerbitan E-Sertifikat yang BELUM terpenuhi (kosong = boleh terbit).
     *  1. Evaluasi kinerja Mentor Lapangan lengkap (jika bobot mentor > 0).
     *  2. Evaluasi akademik DPL Kampus lengkap (jika bobot DPL > 0).
     *  3. Laporan akhir mahasiswa disetujui (status approved).
     *  4. Mahasiswa telah mengisi logbook aktivitas magang.
     *  5. Status magang sudah dinyatakan lulus (COMPLETED).
     *
     * @return array<int, string>
     */
    public function certificateBlockers(): array
    {
        $blockers = array_values($this->evaluationBlockers());

        if ($this->completionReportRequired() && ! $this->has_approved_report) {
            $blockers[] = 'Laporan akhir magang belum disetujui (ACC).';
        }

        if ($blocker = $this->completionLogbookBlocker()) {
            $blockers[] = $blocker;
        }

        if ($blocker = $this->minimumScoreBlocker()) {
            $blockers[] = $blocker;
        }

        if ($this->statusValue() !== ApplicationStatus::COMPLETED->value) {
            $blockers[] = 'Status magang belum dinyatakan lulus / selesai.';
        }

        return $blockers;
    }

    /**
     * Nilai minimum kelulusan (Pengaturan Sistem > Penilaian, E6). Hanya diperiksa setelah
     * penilaian lengkap dan tidak berlaku surut bagi sertifikat yang sudah terbit.
     */
    public function minimumScoreBlocker(): ?string
    {
        $minimum = (int) Setting::get('penilaian.nilai_minimum');
        $placement = $this->placement;
        $evaluation = $placement?->evaluation;

        if ($minimum <= 0 || ! $evaluation || $this->evaluationBlockers() !== [] || $placement->certificate()->exists()) {
            return null;
        }

        $score = round((float) $evaluation->nilai_akhir, 2);
        if ($score >= $minimum) {
            return null;
        }

        $shown = rtrim(rtrim(number_format($score, 2, ',', ''), '0'), ',');

        return "Nilai akhir {$shown} di bawah nilai minimum kelulusan {$minimum}, sehingga sertifikat ditahan.";
    }

    /**
     * Alasan sertifikat ditahan beserta langkah yang bisa diambil peserta, berurutan sesuai
     * certificateBlockers(). Dipakai dasbor, halaman laporan akhir, dan notifikasi peserta.
     *
     * @return list<array{reason: string, action: string, url: ?string, label: ?string}>
     */
    public function certificateHoldGuide(): array
    {
        $chat = route('chat.index');
        $guide = [];
        $evaluation = $this->evaluationBlockers();

        if (isset($evaluation['mentor'])) {
            $guide[] = [
                'reason' => $evaluation['mentor'],
                'action' => 'Nilai diisi oleh Mentor Lapangan. Pastikan logbook dan tugas lapangan sudah lengkap, lalu hubungi mentor lewat Chat bila nilai belum juga diisi.',
                'url' => $chat,
                'label' => 'Hubungi Mentor',
            ];
        }

        if (isset($evaluation['lecturer'])) {
            $guide[] = [
                'reason' => $evaluation['lecturer'],
                'action' => 'Nilai akademik diisi oleh Pembimbing dari kampus atau sekolah. Hubungi Pembimbing lewat Chat agar nilai segera diisi.',
                'url' => $chat,
                'label' => 'Hubungi Pembimbing',
            ];
        }

        if ($this->completionReportRequired() && ! $this->has_approved_report) {
            $reportStatus = strtolower((string) ($this->placement?->finalreport?->status ?? ''));
            $guide[] = [
                'reason' => 'Laporan akhir magang belum disetujui (ACC).',
                'action' => match ($reportStatus) {
                    'revision', 'rejected' => 'Laporan akhir dikembalikan untuk diperbaiki. Baca catatan pemeriksa, perbaiki laporan, lalu unggah ulang.',
                    'pending' => 'Laporan akhir sedang diperiksa. Tunggu persetujuan atau pantau catatan revisi di halaman Laporan Akhir.',
                    default => 'Unggah laporan akhir magang agar dapat diperiksa dan disetujui.',
                },
                'url' => route('student.final_report.index'),
                'label' => 'Buka Laporan Akhir',
            ];
        }

        if ($blocker = $this->completionLogbookBlocker()) {
            $guide[] = [
                'reason' => $blocker,
                'action' => 'Lengkapi logbook yang belum terisi dan perbaiki entri yang dikembalikan oleh mentor.',
                'url' => route('student.logbook.index'),
                'label' => 'Buka Logbook',
            ];
        }

        if ($blocker = $this->minimumScoreBlocker()) {
            $guide[] = [
                'reason' => $blocker,
                'action' => 'Tanyakan kepada Mentor Lapangan dan Pembimbing bagian mana yang perlu diperbaiki, misalnya logbook, laporan akhir, atau proyek. Setelah perbaikan dinilai ulang dan nilai akhir mencapai batas, sertifikat dapat diterbitkan. Admin Dinas dapat membantu lewat Chat.',
                'url' => $chat,
                'label' => 'Buka Chat',
            ];
        }

        if ($this->statusValue() !== ApplicationStatus::COMPLETED->value) {
            $guide[] = [
                'reason' => 'Status magang belum dinyatakan lulus / selesai.',
                'action' => 'Status berubah menjadi Selesai secara otomatis setelah masa magang berakhir dan syarat di atas terpenuhi.',
                'url' => null,
                'label' => null,
            ];
        }

        return $guide;
    }

    /** @return array<string, string> Bidang penilaian yang belum lengkap, menurut peran penilai. */
    public function evaluationBlockers(): array
    {
        $placement = $this->placement;
        $eval = $placement?->evaluation;
        $blockers = [];

        $univ = $eval ? $eval->getUniversity() : null;
        if (! $univ && $this->user) {
            $univ = app(UniversityResolver::class)->forUser($this->user);
        }
        $policy = EvaluationPolicy::for($univ, $placement);
        $scheme = $policy->scheme;
        $weightMentor = $policy->weightMentor;
        $weightLecturer = $policy->weightLecturer;

        $mentorRequired = ($scheme !== 'mentor_only' ? ($weightMentor > 0) : true);
        $lecturerRequired = ($scheme !== 'mentor_only' && $weightLecturer > 0);

        $mentorAspects = $eval?->mentor_aspects_list ?? [];
        if (! empty($mentorAspects)) {
            $mentorEvalComplete = collect($mentorAspects)->every(fn ($a) => isset($a['score']) && (float) $a['score'] > 0);
        } else {
            $mentorEvalComplete = $eval
                && (float) ($eval->nilai_disiplin ?? 0) > 0
                && (float) ($eval->nilai_kinerja ?? 0) > 0
                && (float) ($eval->nilai_laporan ?? 0) > 0;
        }

        $dosenAspects = $eval?->dosen_aspects_list ?? [];
        if (! empty($dosenAspects)) {
            $lecturerEvalComplete = collect($dosenAspects)->every(fn ($a) => isset($a['score']) && (float) $a['score'] > 0);
        } else {
            $lecturerEvalComplete = $eval
                && (
                    ((float) ($eval->score_mastery ?? 0) > 0 && (float) ($eval->score_report ?? 0) > 0 && (float) ($eval->score_attitude ?? 0) > 0)
                    || (float) ($eval->nilai_dosen_calculated ?? 0) > 0
                    || (float) ($eval->nilai_dosen ?? 0) > 0
                    || (float) ($eval->nilai_akademik ?? 0) > 0
                );
        }

        if ($mentorRequired && ! $mentorEvalComplete) {
            $blockers['mentor'] = 'Nilai evaluasi kinerja dari Mentor Lapangan (dinas) belum lengkap.';
        }

        if ($lecturerRequired && ! $lecturerEvalComplete) {
            $blockers['lecturer'] = 'Nilai evaluasi akademik dari Pembimbing (kampus) belum lengkap.';
        }

        return $blockers;
    }

    public function isCertificateEligible(): bool
    {
        return $this->certificateBlockers() === [];
    }

    public function getHasFilledLogbookAttribute(): bool
    {
        $placement = $this->placement;
        if (! $placement) {
            return false;
        }

        if (isset($placement->attributes['logbooks_count'])) {
            return (int) $placement->attributes['logbooks_count'] > 0;
        }

        if ($placement->relationLoaded('logbooks')) {
            return $placement->logbooks->isNotEmpty();
        }

        return $placement->logbooks()->exists();
    }

    /**
     * Memvalidasi apakah pengajuan memenuhi syarat kelulusan:
     * 1. Status wajib ACTIVE.
     * 2. Tanggal sekarang sudah melewati atau sama dengan tanggal selesai magang (now() >= end_date).
     * 3. Syarat administratif (Nilai Mentor Lapangan, Laporan Akhir ACC, & Logbook) terpenuhi.
     */
    public function canBeCompleted(): bool
    {
        $rawStatus = $this->statusValue();

        if ($rawStatus !== ApplicationStatus::ACTIVE->value) {
            return false;
        }

        if ($this->end_date && Carbon::parse($this->end_date)->startOfDay()->isFuture()) {
            return false;
        }

        return $this->can_complete;
    }

    public function isReadyForCompletion(): bool
    {
        return $this->canBeCompleted();
    }

    public function getCanCompleteAttribute(): bool
    {
        $rawStatus = $this->statusValue();

        if ($rawStatus === ApplicationStatus::COMPLETED->value) {
            return true;
        }

        if ($rawStatus !== ApplicationStatus::ACTIVE->value) {
            return false;
        }

        return (! $this->completionReportRequired() || $this->has_approved_report)
            && $this->has_complete_evaluation && $this->completionLogbookBlocker() === null;
    }

    /** Status pengajuan yang menempati kuota divisi */
    public const QUOTA_STATUSES = ['accepted', 'active'];

    /** Jenis dokumen (application_documents.document_type) untuk transkrip nilai atau rapor. */
    public const TRANSCRIPT_DOCUMENT = 'Transkrip Nilai';

    /**
     * Pengajuan yang sedang menempati kuota divisi: diterima/aktif dan masa magangnya belum berakhir.
     */
    public function scopeOccupyingQuota($query)
    {
        $today = now()->toDateString();

        return $query->whereIn('status', self::QUOTA_STATUSES)
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $today));
    }

    /**
     * Versi in-memory dari scopeOccupyingQuota (untuk koleksi yang sudah dimuat).
     */
    public function occupiesQuota(): bool
    {
        return in_array($this->statusValue(), self::QUOTA_STATUSES, true)
            && (empty($this->end_date) || substr((string) $this->end_date, 0, 10) >= now()->toDateString());
    }

    /**
     * Status mentah (string), apa pun bentuk simpanannya (enum atau string lama).
     */
    public function statusValue(): string
    {
        return $this->status instanceof ApplicationStatus
            ? $this->status->value
            : strtolower((string) ($this->status ?? ApplicationStatus::PENDING->value));
    }

    // ------------------------------------------------------------------
    // STANDAR PRIORITAS TINDAKAN ADMIN (dipakai halaman Pengajuan, pusat kendali dinas & kampus)
    //   1 Perlu verifikasi / keputusan (pending, waiting_approval)
    //   2 Siap diluluskan (diterima/aktif + laporan disetujui + nilai lengkap)
    //   3 Pembimbing belum ditetapkan (mentor, atau DPL bila kampus mewajibkan)
    //   4 Magang aktif   5 Diterima (menunggu mulai)   6 Selesai
    //   7 Lainnya / belum mengajukan   8 Ditolak / mengundurkan diri
    // Tingkat 1–3 = perlu tindakan: diurutkan antrean (paling lama menunggu di atas);
    // tingkat lain: terbaru di atas. Versi SQL (actionPrioritySql) wajib identik dengan
    // actionPriority() — dijaga oleh tests/Feature/ActionPriorityDisplayTest.
    // ------------------------------------------------------------------

    /** Batas atas tingkat prioritas yang dianggap "perlu tindakan" */
    public const ACTION_THRESHOLD = 3;

    /**
     * Prioritas tindakan admin (angka kecil = lebih mendesak).
     *
     * @param  bool|null  $requireAdvisor  DPL wajib? null = ikuti kebijakan kampus mahasiswa (universities.require_dpl).
     */
    public function actionPriority(?bool $requireAdvisor = null): int
    {
        $status = $this->statusValue();
        $ongoing = in_array($status, ['accepted', 'active'], true);

        return match (true) {
            in_array($status, ['pending', 'waiting_approval'], true) => 1,
            $status === 'active' && $this->can_complete => 2,
            $ongoing && $this->missingSupervisor($requireAdvisor ?? $this->requiresAdvisor()) !== null => 3,
            $status === 'active' => 4,
            $status === 'accepted' => 5,
            $status === 'completed' => 6,
            in_array($status, ['rejected', 'resigned'], true) => 8,
            default => 7,
        };
    }

    public function needsAction(?bool $requireAdvisor = null): bool
    {
        return $this->actionPriority($requireAdvisor) <= self::ACTION_THRESHOLD;
    }

    /**
     * Keterangan tindakan yang TIDAK terbaca dari badge status (null jika tidak ada).
     * Tingkat 1 (PENDING/WAITING_APPROVAL) sengaja tanpa keterangan: badge-nya sudah menyatakan tindakannya.
     */
    public function actionHint(?bool $requireAdvisor = null): ?string
    {
        $requireAdvisor ??= $this->requiresAdvisor();

        return match ($this->actionPriority($requireAdvisor)) {
            2 => 'Siap diluluskan',
            3 => $this->missingSupervisor($requireAdvisor) === 'mentor' ? 'Mentor belum ditetapkan' : 'Pembimbing belum ditetapkan',
            default => null,
        };
    }

    /**
     * Otomatisasi transisi status dari ACCEPTED ke ACTIVE secara on-the-fly jika tanggal mulai magang
     * telah tiba (today >= start_date) dan mahasiswa belum berstatus active.
     * Jika pengajuan merupakan bagian dari kelompok, seluruh anggota kelompok yang memenuhi syarat
     * (status accepted) beserta record InternshipGroup akan ikut diaktifkan serentak (Single Source of Truth).
     */
    public function autoActivateIfStarted(string $auditAction = 'AUTO_ACTIVATE_ON_THE_FLY'): bool
    {
        $rawStatus = $this->statusValue();
        $today = Carbon::today()->toDateString();

        $effectiveStartDate = $this->start_date ? Carbon::parse($this->start_date)->toDateString() : null;
        if (! $effectiveStartDate && $this->group_id && $this->group?->start_date) {
            $effectiveStartDate = Carbon::parse($this->group->start_date)->toDateString();
            $this->start_date = $effectiveStartDate;
        }

        if ($rawStatus === ApplicationStatus::ACCEPTED->value
            && $effectiveStartDate
            && $effectiveStartDate <= $today) {

            $this->update(['status' => ApplicationStatus::ACTIVE]);
            $this->status = ApplicationStatus::ACTIVE;

            $year = date('Y');
            $paddedId = str_pad($this->id, 3, '0', STR_PAD_LEFT);

            // Pastikan Placement ada untuk mahasiswa ini
            $placement = Placement::firstOrCreate(
                ['application_id' => $this->id],
                [
                    'certificate_hash' => Str::random(32),
                    'certificate_number' => "SERT/{$paddedId}/PEMKOT-SBY/{$year}",
                ]
            );

            if (class_exists(AuditLog::class)) {
                AuditLog::record($auditAction, 'Application', $this->id, [
                    'student_name' => $this->user?->name,
                    'start_date' => $this->start_date,
                    'activated_at' => now()->toDateTimeString(),
                    'reason' => 'Otomatis diaktifkan karena tanggal mulai magang telah tiba.',
                ]);
            }

            // Jika pengajuan kelompok, sinkronkan seluruh anggota kelompok lainnya dan record grup!
            if ($this->group_id) {
                $group = $this->group ?: InternshipGroup::find($this->group_id);
                if ($group) {
                    $group->update(['status' => ApplicationStatus::ACTIVE->value]);

                    $siblingApps = static::where('group_id', $group->id)
                        ->where('id', '!=', $this->id)
                        ->whereIn('status', [ApplicationStatus::ACCEPTED->value, 'accepted'])
                        ->get();

                    foreach ($siblingApps as $sibling) {
                        $sibling->update(['status' => ApplicationStatus::ACTIVE]);
                        $sibling->status = ApplicationStatus::ACTIVE;

                        $sibPaddedId = str_pad($sibling->id, 3, '0', STR_PAD_LEFT);
                        $sibPlacementData = [
                            'certificate_hash' => Str::random(32),
                            'certificate_number' => "SERT/{$sibPaddedId}/PEMKOT-SBY/{$year}",
                        ];

                        if ($placement->mentor_id) {
                            $sibPlacementData['mentor_id'] = $placement->mentor_id;
                            $sibPlacementData['pembimbing_id'] = $placement->mentor_id;
                        }
                        if ($placement->academic_advisor_id) {
                            $sibPlacementData['academic_advisor_id'] = $placement->academic_advisor_id;
                        }

                        Placement::firstOrCreate(
                            ['application_id' => $sibling->id],
                            $sibPlacementData
                        );

                        if (class_exists(AuditLog::class)) {
                            AuditLog::record('AUTO_ACTIVATE_ON_THE_FLY', 'Application', $sibling->id, [
                                'student_name' => $sibling->user?->name,
                                'group_id' => $group->id,
                                'start_date' => $sibling->start_date ?: $this->start_date,
                                'activated_at' => now()->toDateTimeString(),
                                'reason' => 'Otomatis diaktifkan bersama kelompok karena tanggal mulai magang telah tiba.',
                            ]);
                        }
                    }
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Batch sinkronisasi seluruh pengajuan magang yang tanggal mulainya telah tiba (start_date <= today)
     * dari status ACCEPTED ke ACTIVE, mencakup pengajuan individu maupun kelompok secara menyeluruh.
     * Sangat efisien, aman, dan idempotent.
     */
    public static function syncStartedApplications(): int
    {
        $today = Carbon::today()->toDateString();
        $eligibleApps = static::with(['placement', 'group'])
            ->whereIn('status', [ApplicationStatus::ACCEPTED->value, 'accepted'])
            ->whereNotNull('start_date')
            ->whereDate('start_date', '<=', $today)
            ->get();

        $activatedCount = 0;
        foreach ($eligibleApps as $app) {
            if ($app->statusValue() === ApplicationStatus::ACCEPTED->value) {
                if ($app->autoActivateIfStarted()) {
                    $activatedCount++;
                }
            }
        }

        return $activatedCount;
    }

    /**
     * Kunci urut standar untuk koleksi di memori (padanan scopeOrderByActionPriority):
     * prioritas naik; tingkat perlu tindakan = terlama dulu, tingkat lain = terbaru dulu.
     */
    public static function actionSortKey(int $priority, $createdAt, int $id = 0): array
    {
        $ts = $createdAt ? Carbon::parse($createdAt)->getTimestamp() : 0;

        return [$priority, $priority <= self::ACTION_THRESHOLD ? $ts : -$ts, -$id];
    }

    /**
     * DPL wajib menurut kebijakan kampus mahasiswa (default wajib bila kampus tak diketahui).
     * Kampus di-resolve lewat users.university_id — sama dengan versi SQL.
     */
    public function requiresAdvisor(): bool
    {
        $placement = $this->relationLoaded('placement') ? $this->placement : null;

        return EvaluationPolicy::for($this->user?->universityRelation, $placement)->requiresAdvisor;
    }

    /**
     * Pembimbing yang belum ditetapkan pada penempatan: 'mentor', 'dosen', atau null.
     */
    private function missingSupervisor(bool $requireAdvisor): ?string
    {
        $placement = $this->placement;

        if (! $placement || (! $placement->mentor_id && ! $placement->pembimbing_id)) {
            return 'mentor';
        }

        if ($requireAdvisor && ! $placement->academic_advisor_id && ! $placement->advisor_waived_at) {
            return 'dosen';
        }

        return null;
    }

    /**
     * Ekspresi SQL tingkat prioritas (PostgreSQL & SQLite), padanan actionPriority().
     * Kelengkapan nilai mengikuti Application::has_complete_evaluation / Evaluation::is_complete.
     */
    public static function actionPrioritySql(array &$bindings = []): string
    {
        $univField = fn (string $field) => "(SELECT un.{$field} FROM users u JOIN universities un ON un.id = u.university_id WHERE u.id = applications.user_id)";
        $mentorOnly = "(COALESCE({$univField('evaluation_scheme')}, 'mentor_only') = 'mentor_only' OR COALESCE({$univField('weight_lecturer')}, 0) = 0)";
        $lecturerOnly = "(COALESCE({$univField('weight_mentor')}, 100) = 0 AND COALESCE({$univField('weight_lecturer')}, 0) > 0)";
        $requireDpl = "(COALESCE({$univField('require_dpl')}, FALSE) = TRUE AND NOT ({$mentorOnly}))";

        // Sakelar global DPL mati: semua peserta dinilai mentor saja, padanan EvaluationPolicy::for().
        if (! EvaluationPolicy::dplEnabled()) {
            $mentorOnly = '(1 = 1)';
            $lecturerOnly = '(1 = 0)';
            $requireDpl = '(1 = 0)';
        }

        // Penempatan tanpa DPL (advisor_waived_at) dinilai mentor saja, padanan EvaluationPolicy::for().
        // Dijaga keberadaan kolomnya agar daftar tetap jalan sebelum migrasi dijalankan.
        $waived = self::hasAdvisorWaiverColumn() ? 'p.advisor_waived_at IS NOT NULL' : '(1 = 0)';

        $mentorSum = 'COALESCE(ev.nilai_disiplin, 0) + COALESCE(ev.nilai_kinerja, 0) + COALESCE(ev.nilai_laporan, 0)';
        $mentorAll = 'COALESCE(ev.nilai_disiplin, 0) > 0 AND COALESCE(ev.nilai_kinerja, 0) > 0 AND COALESCE(ev.nilai_laporan, 0) > 0';
        $dosenAny = '(COALESCE(ev.nilai_dosen, 0) > 0 OR COALESCE(ev.nilai_akademik, 0) > 0'
            .' OR COALESCE(ev.score_mastery, 0) + COALESCE(ev.score_report, 0) + COALESCE(ev.score_attitude, 0) > 0)';

        $evaluationComplete = "EXISTS (SELECT 1 FROM placements p JOIN evaluations ev ON ev.placement_id = p.id
            WHERE p.application_id = applications.id AND (
                COALESCE(ev.final_score, 0) > 0
                OR ({$mentorOnly} AND {$mentorAll})
                OR ({$waived} AND {$mentorAll})
                OR ({$lecturerOnly} AND {$dosenAny})
                OR (NOT ({$mentorOnly}) AND NOT ({$lecturerOnly}) AND {$mentorSum} > 0 AND {$dosenAny})
            ))";
        $reportApproved = "EXISTS (SELECT 1 FROM placements p JOIN final_reports fr ON fr.placement_id = p.id
            WHERE p.application_id = applications.id AND LOWER(fr.status) = 'approved')";
        $collegeReport = FinalReportPolicy::requiredForSchool(false);
        $schoolReport = FinalReportPolicy::requiredForSchool(true);
        if (! $collegeReport && ! $schoolReport) {
            $reportApproved = '(1 = 1)';
        } elseif ($collegeReport !== $schoolReport) {
            $school = 'EXISTS (SELECT 1 FROM student_profiles sp WHERE sp.user_id = applications.user_id AND sp.education_level = ?)';
            $bindings[] = University::TYPE_SCHOOL;
            $reportApproved = '('.($schoolReport ? "NOT {$school}" : $school)." OR {$reportApproved})";
        }

        $logbookFilled = LogbookCompletionPolicy::eligibilitySql((new self)->getConnection()->getDriverName(), $bindings);
        $mentorMissing = 'NOT EXISTS (SELECT 1 FROM placements p WHERE p.application_id = applications.id
            AND (p.mentor_id IS NOT NULL OR p.pembimbing_id IS NOT NULL))';
        $dosenMissing = "EXISTS (SELECT 1 FROM placements p WHERE p.application_id = applications.id AND p.academic_advisor_id IS NULL AND NOT ({$waived}))";

        return "(CASE
            WHEN applications.status IN ('pending', 'waiting_approval') THEN 1
            WHEN applications.status = 'active' AND {$reportApproved} AND {$evaluationComplete} AND {$logbookFilled} THEN 2
            WHEN applications.status IN ('accepted', 'active') AND ({$mentorMissing} OR ({$dosenMissing} AND {$requireDpl})) THEN 3
            WHEN applications.status = 'active' THEN 4
            WHEN applications.status = 'accepted' THEN 5
            WHEN applications.status = 'completed' THEN 6
            WHEN applications.status IN ('rejected', 'resigned') THEN 8
            ELSE 7
        END)";
    }

    private static ?bool $advisorWaiverColumn = null;

    private static function hasAdvisorWaiverColumn(): bool
    {
        if (self::$advisorWaiverColumn === null) {
            try {
                self::$advisorWaiverColumn = Schema::hasColumn('placements', 'advisor_waived_at');
            } catch (\Throwable) {
                return false;
            }
        }

        return self::$advisorWaiverColumn;
    }

    /**
     * Urutan standar daftar pengajuan: prioritas tindakan, lalu antrean (tingkat 1–3 terlama dulu,
     * tingkat lain terbaru dulu).
     */
    public function scopeOrderByActionPriority($query)
    {
        $bindings = [];
        $tier = self::actionPrioritySql($bindings);

        return $query->orderByRaw("{$tier} ASC", $bindings)
            ->orderByRaw("CASE WHEN {$tier} <= ".self::ACTION_THRESHOLD.' THEN applications.created_at END ASC', $bindings)
            ->orderBy('applications.created_at', 'desc')
            ->orderBy('applications.id', 'desc');
    }

    /**
     * Hanya pengajuan yang butuh tindakan admin (tingkat 1–3). Pemakaian: ->requiringAction()
     */
    public function scopeRequiringAction($query)
    {
        $bindings = [];
        $tier = self::actionPrioritySql($bindings);

        return $query->whereRaw($tier.' <= '.self::ACTION_THRESHOLD, $bindings);
    }
}
