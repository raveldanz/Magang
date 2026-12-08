<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\FinalReport;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\SystemFeedback;
use App\Models\SystemNotification;
use App\Models\University;
use App\Models\User;
use App\Support\ApplicationApprovalPolicy;
use App\Support\EvaluationPolicy;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class NotificationService
{
    /**
     * Get all active, actionable, and database notifications for the given user.
     */
    public static function getNotificationsForUser(User $user): array
    {
        $role = $user->role;
        $agencyId = $user->agency_profile_id;
        $isSuperAdmin = ($role === 'super_admin' || ($role === 'admin' && is_null($agencyId)));
        $isAdminDinas = ($role === 'admin' && ! is_null($agencyId));

        $actionable = [];

        // 1. SUPER ADMIN NOTIFICATIONS
        if ($isSuperAdmin) {
            // A. Universitas Baru Tanpa Akun
            $pendingUnivs = University::needingAdminAccount()->withCount('students')->get();

            foreach ($pendingUnivs as $u) {
                $actionable[] = [
                    'id' => 'univ_'.$u->id,
                    'type' => 'urgent',
                    'category' => 'university',
                    'title' => "Kampus/Sekolah Baru: {$u->name}",
                    'message' => "Terdaftar otomatis dari pendaftaran {$u->students_count} peserta magang. Belum memiliki akun Admin Kampus / PIC.",
                    'time' => $u->created_at ? $u->created_at->diffForHumans() : 'Baru saja',
                    'action_url' => route('admin.universities.index'),
                    'action_label' => 'Buat Akun Kampus',
                    'is_action_required' => true,
                ];
            }

            // B. Instansi Dinas Baru Tanpa Akun Admin Dinas
            $pendingAgencies = AgencyProfile::whereDoesntHave('users', function ($q) {
                $q->where('role', 'admin');
            })->get();

            foreach ($pendingAgencies as $ag) {
                $actionable[] = [
                    'id' => 'agency_'.$ag->id,
                    'type' => 'urgent',
                    'category' => 'agency',
                    'title' => "Instansi Dinas Baru: {$ag->agency_name}",
                    'message' => 'Instansi dinas baru terdaftar dan belum memiliki akun Admin Dinas.',
                    'time' => $ag->created_at ? $ag->created_at->diffForHumans() : 'Baru saja',
                    'action_url' => route('admin.agencies.index'),
                    'action_label' => 'Buat Akun Admin Dinas',
                    'is_action_required' => true,
                ];
            }

            // B2. Pembimbing daftar mandiri dari institusi yang belum punya Admin Kampus/Sekolah
            $pendingAdvisorCount = app(AdvisorApprovalService::class)->pendingWithoutInstitutionAdmin()->count();
            if ($pendingAdvisorCount > 0) {
                $actionable[] = [
                    'id' => 'advisors_pending_approval',
                    'type' => 'warning',
                    'category' => 'account',
                    'title' => "{$pendingAdvisorCount} Pembimbing Menunggu Persetujuan",
                    'message' => 'Pembimbing (dosen/guru) mendaftar sendiri dari institusi yang belum punya Admin Kampus/Sekolah. Periksa lalu setujui agar peserta magang dapat memilihnya.',
                    'time' => 'Perlu persetujuan',
                    'action_url' => route('admin.users.index', ['role' => 'dosen', 'account_status' => 'pending']),
                    'action_label' => 'Periksa Pembimbing',
                    'is_action_required' => true,
                ];
            }

            // C. Pengajuan Magang Baru Menunggu Verifikasi
            $pendingAppsCount = Application::where('status', 'pending')->count();
            if ($pendingAppsCount > 0) {
                $actionable[] = [
                    'id' => 'apps_pending',
                    'type' => 'warning',
                    'category' => 'application',
                    'title' => "{$pendingAppsCount} Pengajuan Magang Menunggu Verifikasi",
                    'message' => 'Terdapat permohonan magang peserta yang menunggu pemeriksaan berkas oleh instansi dinas.',
                    'time' => 'Memerlukan tindakan',
                    'action_url' => route('admin.applications.index'),
                    'action_label' => 'Tinjau Pengajuan',
                    'is_action_required' => true,
                ];
            }

            // C. Tiket Feedback & Laporan Kendala Terbaru
            $pendingFeedbacks = SystemFeedback::where('status', 'pending')->latest()->take(6)->get();
            foreach ($pendingFeedbacks as $fb) {
                $catLabel = match ($fb->category) {
                    'error_bug' => 'Kendala / Bug',
                    'saran_fitur' => 'Saran Fitur',
                    'pertanyaan' => 'Pertanyaan',
                    'koordinasi' => 'Koordinasi',
                    'laporan_chat' => 'Laporan Pesan Chat',
                    default => 'Masukan',
                };
                $actionable[] = [
                    'id' => 'fb_'.$fb->id,
                    'type' => $fb->priority === 'urgent' || in_array($fb->category, ['error_bug', 'laporan_chat'], true) ? 'urgent' : 'info',
                    'category' => 'feedback',
                    'icon' => match ($fb->category) {
                        'error_bug' => '⚠️', 'laporan_chat' => '🚩', default => '💬'
                    },
                    'title' => "Feedback: [{$catLabel}] {$fb->subject}",
                    'message' => "Dari {$fb->sender_name} (".$fb->senderRoleLabel().'): '.Str::limit($fb->message, 80),
                    'time' => $fb->created_at->diffForHumans(),
                    'action_url' => route('admin.feedbacks.show', $fb->id),
                    'action_label' => '✉️ Buka Tiket',
                    'is_action_required' => true,
                ];
            }

            // D. Log Audit & Aktivitas Sistem Terbaru
            $recentAudits = AuditLog::latest()->take(8)->get();
            foreach ($recentAudits as $log) {
                $actionable[] = [
                    'id' => 'audit_'.$log->id,
                    'type' => 'info',
                    'category' => 'audit',
                    'title' => "Aktivitas: {$log->action}",
                    'message' => "Oleh {$log->user_name} (".strtoupper($log->user_role).') pada '.($log->target_type ?? 'Sistem')." #{$log->target_id}. ".Str::limit($log->details ?? '', 70),
                    'time' => $log->created_at ? $log->created_at->diffForHumans() : 'Baru saja',
                    'action_url' => route('admin.audit_logs.index'),
                    'action_label' => 'Buka Log Audit',
                    'is_action_required' => false,
                ];
            }

            // D. Penetapan Pembimbing Belum Lengkap (Mahasiswa Diterima tapi Belum Ada DPL pada kampus yang mewajibkan DPL)
            $unassignedDpl = Placement::whereNull('academic_advisor_id')
                ->whereHas('application', function ($q) {
                    $q->whereIn('status', Application::QUOTA_STATUSES)
                        ->whereHas('user.universityRelation', function ($uq) {
                            $uq->where('require_dpl', true)
                                ->where('evaluation_scheme', '!=', 'mentor_only');
                        });
                })
                ->count();
            // Sakelar DPL global mati: pengingat penetapan DPL tidak relevan.
            if ($unassignedDpl > 0 && EvaluationPolicy::dplEnabled()) {
                $actionable[] = [
                    'id' => 'unassigned_dpl',
                    'type' => 'info',
                    'category' => 'academic',
                    'title' => "{$unassignedDpl} Peserta Magang Belum Memiliki Pembimbing",
                    'message' => 'Peserta Magang telah diterima di instansi dinas namun data Pembimbing belum ditentukan.',
                    'time' => 'Perlu penetapan',
                    'action_url' => route('admin.applications.index'),
                    'action_label' => 'Lihat Penempatan',
                    'is_action_required' => false,
                ];
            }
        }

        // 1.5. SUPERVISOR / TIM KERJA UMUM DAN KEPEGAWAIAN DISPUSIP
        elseif ($role === 'supervisor' || $user->isSupervisor()) {
            $waitingApps = Application::where('status', ApplicationStatus::WAITING_APPROVAL->value)->count();
            if ($waitingApps > 0) {
                $actionable[] = [
                    'id' => 'supervisor_apps_waiting',
                    'type' => 'urgent',
                    'category' => 'application',
                    'title' => "Terdapat {$waitingApps} Pengajuan Magang Menunggu ACC Atasan",
                    'message' => 'Admin telah memverifikasi berkas peserta magang dan menentukan pembimbing lapangan. Silakan periksa dan berikan pengesahan (Double ACC).',
                    'time' => 'Menunggu ACC',
                    'action_url' => route('supervisor.applications.index'),
                    'action_label' => 'Periksa dan Sahkan',
                    'is_action_required' => true,
                ];
            }

            $waitingCerts = Certificate::where('approval_status', 'waiting_approval')->count();
            if ($waitingCerts > 0) {
                $actionable[] = [
                    'id' => 'supervisor_certs_waiting',
                    'type' => 'urgent',
                    'category' => 'evaluation',
                    'title' => "Terdapat {$waitingCerts} Sertifikat Kelulusan Menunggu Pengesahan",
                    'message' => 'Peserta magang telah menuntaskan seluruh kewajiban dan evaluasi. Silakan periksa transkrip nilai dan sahkan e-sertifikat.',
                    'time' => 'Menunggu pengesahan',
                    'action_url' => route('supervisor.certificates.index'),
                    'action_label' => 'Sahkan Sertifikat',
                    'is_action_required' => true,
                ];
            }

            if ($waitingApps === 0 && $waitingCerts === 0) {
                $actionable[] = [
                    'id' => 'supervisor_all_good',
                    'type' => 'info',
                    'category' => 'general',
                    'title' => 'Seluruh Pengajuan dan Sertifikat Telah Disahkan',
                    'message' => 'Tidak ada pengajuan magang atau e-sertifikat yang tertunda saat ini. Anda dapat memantau sebaran pembimbing di menu Monitoring.',
                    'time' => 'Terbarui',
                    'action_url' => route('supervisor.dashboard'),
                    'action_label' => 'Buka Monitoring',
                    'is_action_required' => false,
                ];
            }
        }

        // 2. ADMIN DINAS NOTIFICATIONS
        elseif ($isAdminDinas) {
            $agencyAppsCount = Application::where('status', 'pending')
                ->whereHas('unit', fn ($q) => $q->where('agency_profile_id', $agencyId))
                ->count();
            if ($agencyAppsCount > 0) {
                $actionable[] = [
                    'id' => 'agency_apps_pending',
                    'type' => 'warning',
                    'category' => 'application',
                    'title' => "{$agencyAppsCount} Berkas Pendaftar Menunggu Verifikasi",
                    'message' => 'Terdapat pendaftar magang baru di instansi dinas Anda yang menunggu proses verifikasi dan seleksi.',
                    'time' => 'Memerlukan tindakan',
                    'action_url' => route('admin.applications.index'),
                    'is_action_required' => true,
                ];
            }

            $pendingLogbooks = Logbook::where('status', 'pending')
                ->whereHas('placement.application.unit', fn ($q) => $q->where('agency_profile_id', $agencyId))
                ->count();
            if ($pendingLogbooks > 0) {
                $actionable[] = [
                    'id' => 'agency_logbooks_pending',
                    'type' => 'info',
                    'category' => 'logbook',
                    'title' => "{$pendingLogbooks} Logbook Peserta Magang Perlu Review",
                    'message' => 'Peserta Magang telah mengunggah logbook harian aktivitas kerja.',
                    'time' => 'Monitoring dinas',
                    'action_url' => route('admin.logbooks.index'),
                    'action_label' => 'Cek Logbook',
                    'is_action_required' => false,
                ];
            }
        }

        // 3. DOSEN PEMBIMBING NOTIFICATIONS
        elseif ($role === 'dosen' || $role === 'academic_advisor') {
            // Mahasiswa Bimbingan Baru
            $placements = Placement::where('academic_advisor_id', $user->id)
                ->with(['application.user.studentProfile', 'application.unit.agencyProfile'])
                ->latest()
                ->get();

            $pendingLogbooksCount = Logbook::whereIn('placement_id', $placements->pluck('id'))
                ->where(function ($q) {
                    $q->whereNull('lecturer_status')->orWhere('lecturer_status', 'pending');
                })
                ->count();

            if ($pendingLogbooksCount > 0) {
                $actionable[] = [
                    'id' => 'dosen_logbook_pending',
                    'type' => 'warning',
                    'category' => 'logbook',
                    'title' => "{$pendingLogbooksCount} Logbook Bimbingan Menunggu Evaluasi",
                    'message' => 'Peserta bimbingan Anda telah mengisi logbook aktivitas harian yang perlu diberi catatan/tinjauan.',
                    'time' => 'Menunggu review',
                    'action_url' => route('lecturer.logbooks.index'),
                    'action_label' => 'Review Logbook',
                    'is_action_required' => true,
                ];
            }

            // Laporan Akhir Siap Dinilai
            $pendingReportsCount = FinalReport::whereIn('placement_id', $placements->pluck('id'))
                ->where('status', 'pending')
                ->count();

            if ($pendingReportsCount > 0) {
                $actionable[] = [
                    'id' => 'dosen_report_pending',
                    'type' => 'urgent',
                    'category' => 'evaluation',
                    'title' => "{$pendingReportsCount} Laporan Akhir Peserta Magang Siap Dinilai",
                    'message' => 'Peserta Magang telah menyelesaikan masa magang dan mengunggah laporan akhir magang.',
                    'time' => 'Perlu penilaian',
                    'action_url' => route('lecturer.monitoring.index'),
                    'action_label' => 'Beri Nilai Akhir',
                    'is_action_required' => true,
                ];
            }

            if ($placements->count() > 0) {
                $actionable[] = [
                    'id' => 'dosen_students_active',
                    'type' => 'info',
                    'category' => 'academic',
                    'title' => "Total {$placements->count()} Peserta Magang dalam Bimbingan Anda",
                    'message' => 'Pantau kemajuan kegiatan magang peserta bimbingan di instansi Pemkot Surabaya.',
                    'time' => 'Portal Pembimbing',
                    'action_url' => route('lecturer.monitoring.index'),
                    'is_action_required' => false,
                ];
            }
        }

        // 4. MENTOR LAPANGAN NOTIFICATIONS
        elseif ($role === 'mentor' || $role === 'pembimbing') {
            // Lingkup & hitungan sama persis dengan Daftar Tugas di dasbor mentor (MentorTaskList):
            // mahasiswa bimbingan sendiri + fallback Kepala Unit, bukan seluruh mahasiswa instansi.
            ['tasks' => $mentorTasks, 'summary' => $mentorSummary] = app(MentorTaskList::class)->forMentor($user);

            if ($mentorSummary['pending_logbook_days'] > 0) {
                $actionable[] = [
                    'id' => 'mentor_logbook_pending',
                    'type' => 'warning',
                    'category' => 'logbook',
                    'title' => "{$mentorSummary['pending_logbook_days']} Logbook Harian Menunggu Pemeriksaan Anda",
                    'message' => "Dari {$mentorSummary['pending_logbook_students']} peserta bimbingan. Buka untuk memeriksa per minggu.",
                    'time' => 'Menunggu pemeriksaan',
                    'action_url' => route('mentor.logbooks.index'),
                    'action_label' => 'Periksa Logbook',
                    'is_action_required' => true,
                ];
            }

            foreach ($mentorTasks->where('type', 'report') as $task) {
                $actionable[] = [
                    'id' => 'mentor_report_pending_'.$task['placement_id'],
                    'type' => 'warning',
                    'category' => 'laporan',
                    'title' => "Laporan Akhir {$task['student_name']} Menunggu Persetujuan",
                    'message' => $task['description'],
                    'time' => 'Menunggu pemeriksaan',
                    'action_url' => $task['url'],
                    'action_label' => $task['button'],
                    'is_action_required' => true,
                ];
            }

            foreach ($mentorTasks->where('type', 'evaluation') as $task) {
                $actionable[] = [
                    'id' => 'mentor_evaluation_due_'.$task['placement_id'],
                    'type' => $task['urgent'] ? 'urgent' : 'warning',
                    'category' => 'nilai',
                    'title' => "Nilai Akhir {$task['student_name']} Belum Diisi",
                    'message' => $task['description'],
                    'time' => $task['badge'] ?? 'Segera diisi',
                    'action_url' => $task['url'],
                    'action_label' => $task['button'],
                    'is_action_required' => true,
                ];
            }
        }

        // 5. MAHASISWA NOTIFICATIONS
        elseif ($role === 'mahasiswa') {
            $latestApp = Application::where('user_id', $user->id)->latest()->first();
            if ($latestApp) {
                $status = $latestApp->status instanceof \BackedEnum ? $latestApp->status->value : strtolower((string) $latestApp->status);
                if ($status === 'pending') {
                    $actionable[] = [
                        'id' => 'student_app_pending',
                        'type' => 'warning',
                        'category' => 'application',
                        'title' => 'Pengajuan Magang Sedang Diverifikasi Dinas',
                        'message' => 'Berkas pendaftaran Anda sedang dalam tahap seleksi oleh pihak instansi kedinasan.',
                        'time' => $latestApp->created_at ? $latestApp->created_at->diffForHumans() : 'Terkirim',
                        'action_url' => route('student.logbook.index'),
                        'action_label' => 'Pantau Status',
                        'is_action_required' => false,
                    ];
                } elseif ($status === 'waiting_approval') {
                    $actionable[] = [
                        'id' => 'student_waiting_approval',
                        'type' => 'warning',
                        'category' => 'application',
                        'title' => 'Pengajuan Magang Menunggu ACC Atasan Dispusip',
                        'message' => 'Berkas dan pembimbing lapangan Anda telah diverifikasi oleh Admin Dinas dan saat ini sedang menunggu pengesahan akhir oleh Atasan (Tim Kerja Umum dan Kepegawaian).',
                        'time' => 'Menunggu ACC',
                        'action_url' => route('dashboard'),
                        'action_label' => 'Lihat Status',
                        'is_action_required' => false,
                    ];
                } elseif (in_array($status, ['accepted', 'active'])) {
                    $placement = Placement::where('application_id', $latestApp->id)->first();
                    $requiresAdvisor = $latestApp->requiresAdvisor();
                    if ($requiresAdvisor && (! $placement || empty($placement->academic_advisor_id))) {
                        $actionable[] = [
                            'id' => 'student_need_dpl',
                            'type' => 'urgent',
                            'category' => 'academic',
                            'title' => 'Selamat! Pengajuan Diterima - Silakan Pilih Pembimbing',
                            'message' => 'Permohonan magang Anda telah disetujui. Lengkapi data Pembimbing pada dashboard.',
                            'time' => 'Tindakan diperlukan',
                            'action_url' => route('dashboard'),
                            'action_label' => 'Pilih Pembimbing',
                            'is_action_required' => true,
                        ];
                    } else {
                        $actionable[] = [
                            'id' => 'student_ready',
                            'type' => 'success',
                            'category' => 'academic',
                            'title' => 'Data Pembimbing Lengkap dan Magang Siap Dilaksanakan',
                            'message' => $requiresAdvisor
                                ? 'Mentor Dinas dan Pembimbing telah terhubung. Jangan lupa untuk mengisi logbook harian secara berkala.'
                                : 'Mentor Dinas telah terhubung. Jangan lupa untuk mengisi logbook harian secara berkala.',
                            'time' => 'Aktif',
                            'action_url' => route('student.logbook.index'),
                            'action_label' => 'Buka Logbook',
                            'is_action_required' => false,
                        ];
                    }
                }

                if (($status === 'completed' || ($status === 'active' && $latestApp->end_date && Carbon::parse($latestApp->end_date)->startOfDay()->isPast()))
                    && ! $latestApp->placement?->certificate()->exists()
                    && ($hold = $latestApp->certificateHoldGuide()) !== []) {
                    $first = $hold[0];
                    $actionable[] = [
                        'id' => 'student_certificate_held',
                        'type' => 'urgent',
                        'category' => 'certificate',
                        'title' => 'Sertifikat Magang Ditahan',
                        'message' => $first['reason'].' '.$first['action'].(count($hold) > 1 ? ' Masih ada '.(count($hold) - 1).' syarat lain; lihat rinciannya di Dasbor.' : ''),
                        'time' => 'Tindakan diperlukan',
                        'action_url' => $first['url'] ?? route('dashboard'),
                        'action_label' => $first['label'] ?? 'Lihat Dasbor',
                        'is_action_required' => true,
                    ];
                }

                if ($status === 'rejected') {
                    $actionable[] = [
                        'id' => 'student_rejected',
                        'type' => 'urgent',
                        'category' => 'application',
                        'title' => 'Pengajuan Magang Belum Diterima',
                        'message' => 'Catatan: "'.($latestApp->rejection_reason ?? $latestApp->rejection_note ?? 'Kuota instansi belum mencukupi').'". Anda dapat mengajukan ulang.',
                        'time' => 'Pemberitahuan',
                        'action_url' => route('student.application.create'),
                        'action_label' => 'Ajukan Ulang',
                        'is_action_required' => true,
                    ];
                }
            } else {
                $actionable[] = [
                    'id' => 'student_no_app',
                    'type' => 'info',
                    'category' => 'application',
                    'title' => 'Selamat Datang di Portal Magang Terpadu',
                    'message' => 'Silakan lengkapi profil Anda dan ajukan permohonan magang pada unit instansi yang tersedia.',
                    'time' => 'Langkah Awal',
                    'action_url' => route('student.application.create'),
                    'action_label' => 'Daftar Magang',
                    'is_action_required' => true,
                ];
            }

            // Balasan Feedback untuk Mahasiswa
            $myAnsweredFeedbacks = SystemFeedback::where('user_id', $user->id)
                ->whereNotNull('admin_response')
                ->latest()
                ->take(3)
                ->get();

            foreach ($myAnsweredFeedbacks as $afb) {
                $actionable[] = [
                    'id' => 'my_fb_'.$afb->id,
                    'type' => 'success',
                    'category' => 'feedback',
                    'title' => "Tanggapan atas Masukan: {$afb->subject}",
                    'message' => 'Admin telah membalas masukan Anda: "'.Str::limit($afb->admin_response, 80).'"',
                    'time' => $afb->responded_at ? $afb->responded_at->diffForHumans() : 'Baru saja',
                    'action_url' => route('feedbacks.show', $afb->id),
                    'action_label' => 'Lihat Tanggapan',
                    'is_action_required' => false,
                ];
            }
        }

        // 6. UNIVERSITAS NOTIFICATIONS
        elseif ($role === 'universitas') {
            $univId = $user->university_id;
            $univ = $univId ? University::find($univId) : null;
            if ($univ) {
                $dosenCount = User::whereIn('role', ['dosen', 'academic_advisor'])->where('university_id', $univ->id)->count();
                $studentCount = User::where('role', 'mahasiswa')->where('university_id', $univ->id)->count();

                $pendingAdvisorCount = app(AdvisorApprovalService::class)->pendingForInstitutionAdmin($user)->count();
                if ($pendingAdvisorCount > 0) {
                    $actionable[] = [
                        'id' => 'univ_advisors_pending_approval',
                        'type' => 'urgent',
                        'category' => 'account',
                        'title' => "{$pendingAdvisorCount} Pembimbing Menunggu Persetujuan Anda",
                        'message' => 'Pembimbing (dosen/guru) dari institusi Anda mendaftar sendiri. Setujui agar peserta magang dapat memilihnya.',
                        'time' => 'Perlu persetujuan',
                        'action_url' => route('university.lecturers.index'),
                        'action_label' => 'Periksa Pembimbing',
                        'is_action_required' => true,
                    ];
                }

                if ($dosenCount === 0) {
                    $actionable[] = [
                        'id' => 'univ_no_dosen',
                        'type' => 'warning',
                        'category' => 'university',
                        'title' => 'Belum Ada Pembimbing Terdaftar',
                        'message' => 'Daftarkan akun Pembimbing resmi kampus agar peserta magang dapat memilih Pembimbing dengan mudah.',
                        'time' => 'Perlu kelengkapan',
                        'action_url' => route('university.lecturers.index'),
                        'action_label' => 'Tambah Pembimbing',
                        'is_action_required' => true,
                    ];
                }

                if (empty($univ->pic_name) || empty($univ->address)) {
                    $actionable[] = [
                        'id' => 'univ_profile_incomplete',
                        'type' => 'info',
                        'category' => 'university',
                        'title' => 'Lengkapi Data Profil dan Kop Surat Kampus',
                        'message' => 'Lengkapi data PIC Rektorat/Dekanat dan format kop surat resmi untuk penerbitan surat pengantar peserta magang.',
                        'time' => 'Profil instansi',
                        'action_url' => route('university.profile.index'),
                        'action_label' => 'Lengkapi Profil',
                        'is_action_required' => false,
                    ];
                }

                $actionable[] = [
                    'id' => 'univ_overview',
                    'type' => 'info',
                    'category' => 'university',
                    'title' => "Portal Mitra Magang: {$univ->name}",
                    'message' => "Tercatat {$studentCount} Peserta Magang dan {$dosenCount} Pembimbing aktif pada program magang Pemkot Surabaya.",
                    'time' => 'Terhubung',
                    'action_url' => route('university.profile.index'),
                    'action_label' => 'Buka Profil Kampus',
                    'is_action_required' => false,
                ];
            }
        }

        // 7. DATABASE STORED NOTIFICATIONS
        $dbNotifications = SystemNotification::forUser($user)->latest()->take(10)->get();
        foreach ($dbNotifications as $dn) {
            $actionable[] = [
                'id' => 'db_'.$dn->id,
                'type' => $dn->type,
                'category' => $dn->category,
                'icon' => $dn->icon,
                'title' => $dn->title,
                'message' => $dn->message,
                'time' => $dn->created_at->diffForHumans(),
                'action_url' => $dn->action_url,
                'action_label' => $dn->action_label ?? 'Buka Detail',
                'is_action_required' => $dn->type === 'urgent' || $dn->type === 'warning',
                'is_read' => ! is_null($dn->read_at),
            ];
        }

        return $actionable;
    }

    /**
     * Get unread notification count for user
     */
    public static function getUnreadCount(User $user): int
    {
        $notifs = self::getNotificationsForUser($user);
        $count = 0;
        foreach ($notifs as $n) {
            if (! empty($n['is_action_required']) || empty($n['is_read'])) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Determine if the notification red dot badge should be visible
     */
    public static function hasUnreadDot(User $user, ?array $preloadedNotifs = null): bool
    {
        $notifs = $preloadedNotifs ?? self::getNotificationsForUser($user);
        if (empty($notifs)) {
            return false;
        }

        $lastRead = $user->last_notification_read_at;

        // If user has never marked as read, show dot if any notifications exist
        if (is_null($lastRead)) {
            return true;
        }

        // If user already marked read today
        if ($lastRead->isToday()) {
            // Only show red dot if there are unread DB notifications created AFTER last read
            $hasNewAfterRead = SystemNotification::forUser($user)
                ->whereNull('read_at')
                ->where('created_at', '>', $lastRead)
                ->exists();

            return $hasNewAfterRead;
        }

        // If last read was BEFORE today (e.g. yesterday or earlier):
        // Re-trigger red dot if there are unresolved urgent / action-required items
        $hasUrgentPending = false;
        foreach ($notifs as $n) {
            if (! empty($n['is_action_required']) || in_array($n['type'] ?? '', ['urgent', 'warning'])) {
                $hasUrgentPending = true;
                break;
            }
        }

        return $hasUrgentPending;
    }

    /**
     * Kirim notifikasi ke akun supervisor ketika pengajuan diteruskan untuk disetujui.
     */
    public static function notifySupervisorForApplication(Application $application): void
    {
        $studentName = $application->user?->name ?? 'Peserta Magang';
        SystemNotification::send(
            title: 'Pengajuan Magang Menunggu Persetujuan Atasan',
            message: "Pengajuan magang atas nama {$studentName} telah diverifikasi oleh Admin Dispusip dan menunggu persetujuan Anda.",
            userId: null,
            targetRole: 'supervisor',
            actionUrl: route('supervisor.applications.show', $application->id),
            actionLabel: 'Tinjau Pengajuan',
            type: 'warning',
            category: 'application'
        );

        if ($delegate = ApplicationApprovalPolicy::delegateFor($application)) {
            SystemNotification::send(
                title: 'Pengajuan Magang Menunggu Persetujuan Plt',
                message: "Pengajuan atas nama {$studentName} menunggu keputusan Anda.",
                userId: $delegate->id,
                targetRole: null,
                actionUrl: route('admin.applications.show', $application->id),
                actionLabel: 'Tinjau Pengajuan',
                type: 'warning',
                category: 'application'
            );
        }
    }

    /**
     * Kirim notifikasi ke akun supervisor ketika sertifikat diterbitkan dan menunggu pengesahan.
     */
    public static function notifySupervisorForCertificate(Certificate $certificate): void
    {
        $studentName = $certificate->placement?->application?->user?->name ?? 'Peserta Magang';
        SystemNotification::send(
            title: 'Sertifikat Kelulusan Menunggu Pengesahan Atasan',
            message: "Sertifikat magang untuk peserta {$studentName} telah diterbitkan dan menunggu pengesahan resmi Anda.",
            userId: null,
            targetRole: 'supervisor',
            actionUrl: route('supervisor.certificates.index'),
            actionLabel: 'Sahkan Sertifikat',
            type: 'warning',
            category: 'certificate'
        );
    }
}
