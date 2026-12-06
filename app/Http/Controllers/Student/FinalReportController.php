<?php

namespace App\Http\Controllers\Student;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreFinalReportRequest;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\FinalReport;
use App\Models\InternshipProject;
use App\Services\FinalReportUpload;
use App\Support\EvaluationPolicy;
use App\Support\FinalReportPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FinalReportController extends Controller
{
    /**
     * Tampilkan Halaman Laporan Akhir Mahasiswa
     */
    public function index(FinalReportPolicy $policy)
    {
        // 1. Ambil pengajuan magang yang aktif / terbaru
        $application = Application::with(['placement.finalreport', 'placement.internshipProjects', 'placement.evaluation', 'unit.agencyProfile'])
            ->where('user_id', Auth::id())
            ->whereNotIn('status', ['rejected', 'resigned'])
            ->whereHas('placement')
            ->latest()
            ->first()
            ?? Application::with(['placement.finalreport', 'placement.internshipProjects', 'placement.evaluation', 'unit.agencyProfile'])
                ->where('user_id', Auth::id())
                ->whereNotIn('status', ['rejected', 'resigned'])
                ->latest()
                ->first();

        // 2. Cegat HANYA jika mahasiswa benar-benar BELUM PERNAH daftar magang
        if (! $application) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki pengajuan magang aktif. Silakan daftar magang terlebih dahulu.');
        }

        $rawStatus = $application->status instanceof ApplicationStatus ? $application->status->value : (string) ($application->status ?? 'NONE');
        $lifecycle = strtoupper($rawStatus);
        $placement = $application->placement;
        $finalReport = null;
        $evaluation = null;
        $projects = collect();
        $reportRequired = $application->completionReportRequired();

        // 3. Jika sudah diterima dan memiliki placement, baru cek DPL & ambil data laporan
        if ($placement) {
            // Syarat Wajib: DPL Harus Sudah Dipilih sebelum mengisi/mengakses Laporan Akhir
            if (EvaluationPolicy::dplEnabled() && empty($placement->academic_advisor_id) && empty($placement->pembimbing_id)
                && ($reportRequired || $application->status !== ApplicationStatus::COMPLETED)) {
                return redirect()->route('dashboard')->with('error', 'Silakan pilih Pembimbing terlebih dahulu sebelum mengakses pengunggahan Laporan Akhir.');
            }

            $finalReport = $placement->finalreport;
            $evaluation = $placement->evaluation;
            $projects = InternshipProject::with(['members.placement.application.user.studentProfile'])
                ->where(function ($q) use ($placement) {
                    $q->where('placement_id', $placement->id)
                        ->orWhereHas('members', fn ($m) => $m->where('placement_id', $placement->id));
                })
                ->latest()
                ->get();
        }

        // 4. Kirimkan $lifecycle ke view agar kartu alur/stepper muncul saat masih pending
        return view('student.final_report', compact('application', 'placement', 'finalReport', 'evaluation', 'lifecycle', 'projects', 'policy', 'reportRequired'));
    }

    public function store(StoreFinalReportRequest $request, FinalReportUpload $uploads)
    {
        $application = $request->application();
        $placement = $application?->placement;

        if (! $placement) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak: Data penempatan tidak ditemukan.');
        }

        if ($request->isCompletedWithoutReportRequirement()) {
            return redirect()->route('student.final_report.index')->with('error', 'Pengunggahan laporan akhir telah ditutup karena magang Anda sudah selesai.');
        }

        if (EvaluationPolicy::dplEnabled() && empty($placement->academic_advisor_id) && empty($placement->pembimbing_id)) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak: Silakan pilih Pembimbing terlebih dahulu.');
        }

        $student = $request->user();
        $report = $uploads->save($placement, $student, $request->validated());
        if (! $report) {
            return redirect()->route('student.final_report.index')->with('error', 'Laporan akhir yang sudah disetujui tidak dapat diubah atau diunggah ulang.');
        }

        $placement->unsetRelation('finalreport');
        $placement->syncCompletionStatus();

        AuditLog::record('STUDENT_REPORT_SUBMIT', 'FinalReport', $report->id, [
            'student_name' => $student->name,
            'title' => $report->title,
            'file_path' => $report->file_path,
        ]);

        return redirect()->route('student.final_report.index')->with('success', 'Laporan akhir magang berhasil diperbarui dan disimpan.');
    }

    /**
     * Buka / Unduh Berkas Naskah Laporan Akhir dengan Nama Terformat & Otorisasi Ketat
     */
    public function showFile(Request $request, $id)
    {
        $report = FinalReport::with([
            'placement.application.user.studentProfile',
            'placement.application.unit.agencyProfile',
            'placement.mentor',
            'placement.academicAdvisor',
        ])->findOrFail($id);

        $currentUser = Auth::user();
        $placement = $report->placement;
        $application = $placement?->application;
        $student = $application?->user;

        // Validasi Otorisasi Hak Akses Multi-Role
        $isAuthorized = false;
        $isSuperAdmin = $currentUser->isSuperAdmin();

        if ($isSuperAdmin) {
            $isAuthorized = true;
        } elseif (in_array($currentUser->role, ['admin', 'supervisor'], true)) {
            // Admin Dinas atau Supervisor (Kepala Dinas) instansi yang sama
            if ($currentUser->agency_profile_id && optional($application?->unit)->agency_profile_id === $currentUser->agency_profile_id) {
                $isAuthorized = true;
            }
        } elseif (in_array($currentUser->role, ['mentor', 'pembimbing'])) {
            // Pembimbing lapangan penempatan atau instansi terkait
            if ($placement && ($placement->mentor_id === $currentUser->id || $placement->pembimbing_id === $currentUser->id)) {
                $isAuthorized = true;
            } elseif ($currentUser->agency_profile_id && optional($application?->unit)->agency_profile_id === $currentUser->agency_profile_id) {
                $isAuthorized = true;
            }
        } elseif (in_array($currentUser->role, ['dosen', 'academic_advisor'])) {
            // DPL penempatan atau satu perguruan tinggi
            if ($placement && $placement->academic_advisor_id === $currentUser->id) {
                $isAuthorized = true;
            } elseif ($currentUser->university_id && $student?->university_id === $currentUser->university_id) {
                $isAuthorized = true;
            }
        } elseif (in_array($currentUser->role, ['university', 'admin_univ', 'universitas'])) {
            // Pengelola magang universitas
            if ($currentUser->university_id && $student?->university_id === $currentUser->university_id) {
                $isAuthorized = true;
            }
        } elseif ($currentUser->role === 'mahasiswa') {
            // Mahasiswa pemilik berkas laporan
            if ($application && $application->user_id === $currentUser->id) {
                $isAuthorized = true;
            }
        }

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka naskah laporan akhir ini.');
        }

        // Resolusi Lokasi Berkas Fisik
        $filePath = $report->file_path ?? $report->final_report_path;
        $realPath = null;

        $candidatePaths = [
            $filePath ? Storage::disk('local')->path($filePath) : null,
            $filePath ? storage_path('app/public/'.$filePath) : null,
            $filePath ? public_path('storage/'.$filePath) : null,
            Storage::disk('local')->path('final_reports/default.pdf'),
            storage_path('app/public/final_reports/default.pdf'),
            public_path('storage/final_reports/default.pdf'),
        ];

        // Jika file asli berformat DOC/DOCX dan bukan paksa unduh, prioritaskan berkas PDF pendamping agar dapat dibuka langsung di browser
        if (! $request->boolean('download') && in_array(strtolower(pathinfo($filePath ?? '', PATHINFO_EXTENSION)), ['doc', 'docx'])) {
            $pdfCandidate = preg_replace('/\.(docx|doc)$/i', '.pdf', $filePath);
            array_unshift($candidatePaths,
                Storage::disk('local')->path($pdfCandidate),
                storage_path('app/public/'.$pdfCandidate),
                public_path('storage/'.$pdfCandidate)
            );
        }

        foreach ($candidatePaths as $candidate) {
            if ($candidate && file_exists($candidate) && is_file($candidate) && filesize($candidate) > 0) {
                $realPath = $candidate;
                break;
            }
        }

        if (! $realPath || ! file_exists($realPath)) {
            return redirect()->back()->with('error', 'Berkas naskah laporan akhir belum tersedia atau sedang disiapkan oleh peserta magang.');
        }

        // Susun Nama Berkas Bersih untuk Browser / Download: Laporan_Akhir_[NIM]_[Nama_Mahasiswa].[ext]
        $studentName = $student?->name ?? 'Peserta Magang';
        $nim = $student?->studentProfile?->nim ?? 'NIM';
        $cleanNim = preg_replace('/[^A-Za-z0-9]/', '', $nim) ?: 'NIM';
        $cleanName = Str::slug($studentName, '_') ?: 'Peserta Magang';
        $ext = pathinfo($realPath, PATHINFO_EXTENSION) ?: 'pdf';
        $downloadFilename = "Laporan_Akhir_{$cleanNim}_{$cleanName}.{$ext}";

        $mimeType = match (strtolower($ext)) {
            'pdf' => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            default => mime_content_type($realPath) ?: 'application/octet-stream',
        };

        $forceDownload = $request->boolean('download') || ! in_array(strtolower($ext), ['pdf', 'png', 'jpg', 'jpeg']);
        $disposition = $forceDownload ? 'attachment' : 'inline';

        return response()->file($realPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => "{$disposition}; filename=\"{$downloadFilename}\"",
            'Cache-Control' => 'no-cache, private, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
