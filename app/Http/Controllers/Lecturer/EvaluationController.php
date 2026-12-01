<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Evaluation;
use App\Models\FinalReport;
use App\Models\Placement;
use App\Models\University;
use App\Services\StudentNotifier;
use App\Services\UniversityResolver;
use App\Support\EvaluationPolicy;
use App\Support\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    /**
     * Helper untuk validasi bahwa penempatan mahasiswa benar dibimbing oleh DPL yang login
     */
    protected function getAuthorizedPlacement($placementId)
    {
        $lecturer = Auth::user();

        // Cari berdasarkan placement_id atau application_id sebagai fallback
        $placement = Placement::with([
            'application.user.studentProfile',
            'application.unit.agencyProfile',
            'mentor',
            'pembimbing',
            'evaluation',
            'finalreport',
        ])->find($placementId) ?? Placement::with([
            'application.user.studentProfile',
            'application.unit.agencyProfile',
            'mentor',
            'pembimbing',
            'evaluation',
            'finalreport',
        ])->where('application_id', $placementId)->firstOrFail();

        // Otorisasi: DPL yang ditugaskan (academic_advisor_id) atau Super Admin
        $isAssignedAdvisor = ($placement->academic_advisor_id === $lecturer->id);
        $isSuperAdmin = $lecturer->isSuperAdmin();

        if (! $isAssignedAdvisor && ! $isSuperAdmin) {
            abort(403, 'Akses Ditolak: Anda bukan Pembimbing yang ditugaskan untuk peserta magang ini.');
        }

        return $placement;
    }

    /**
     * Tampilkan formulir penilaian bimbingan & laporan akademik kampus
     */
    public function create($placementId)
    {
        $placement = $this->getAuthorizedPlacement($placementId);

        if (! EvaluationPolicy::dplEnabled()) {
            return redirect()->route('lecturer.students.show', $placement->id)->with('error', 'Penilaian Pembimbing sedang tidak dipakai. Hubungi Super Admin.');
        }

        $student = $placement->application->user;
        $profile = $student->studentProfile;
        $unit = $placement->application->unit;
        $agencyProfile = $unit?->agencyProfile ?? $placement->agencyProfile;
        $mentor = $placement->mentor ?? $placement->pembimbing;
        $evaluation = $placement->evaluation;

        $univ = $evaluation?->getUniversity();
        if (! $univ && $student) {
            $univ = app(UniversityResolver::class)->forUser($student);
        }

        // Sama seperti mentor: form tetap bisa dibuka, tetapi terkunci bila magang belum berjalan / sudah selesai.
        $lockReason = $placement->evaluationLockReason();

        return view('lecturer.evaluation', compact(
            'lockReason',
            'placement',
            'student',
            'profile',
            'unit',
            'agencyProfile',
            'mentor',
            'evaluation',
            'univ'
        ));
    }

    /**
     * Simpan nilai bimbingan akademik dan catatan dosen kampus
     */
    public function store(Request $request, $placementId)
    {
        $placement = $this->getAuthorizedPlacement($placementId);

        if ($lockReason = $placement->evaluationLockReason()) {
            return redirect()->route('lecturer.students.show', $placement->id)->with('error', $lockReason);
        }

        if (! EvaluationPolicy::dplEnabled()) {
            return redirect()->route('lecturer.students.show', $placement->id)->with('error', 'Penilaian Pembimbing sedang tidak dipakai. Hubungi Super Admin.');
        }

        $evaluation = Evaluation::firstOrNew(['placement_id' => $placement->id]);
        $univ = $evaluation->getUniversity();
        if (! $univ && $placement->application?->user) {
            $u = $placement->application->user;
            if ($u->university_id) {
                $univ = University::find($u->university_id);
            }
        }
        $policy = EvaluationPolicy::for($univ, $placement);
        $scheme = $policy->scheme;
        $weightMentor = $policy->weightMentor;
        $weightLecturer = $policy->weightLecturer;
        $isMentorOnly = ($scheme === 'mentor_only' || $weightLecturer === 0);

        $rules = [
            'catatan_dosen' => 'nullable|string|max:1500',
            'feedback_dosen' => 'nullable|string|max:1500',
        ];

        if (! $isMentorOnly) {
            if ($request->has('aspects')) {
                $rules['aspects'] = 'required|array|min:1';
                $rules['aspects.*.name'] = 'required|string|max:150';
                $rules['aspects.*.score'] = 'required|numeric|min:0|max:100';
            } else {
                $rules['score_mastery'] = 'required|numeric|min:0|max:100';
                $rules['score_report'] = 'required|numeric|min:0|max:100';
                $rules['score_attitude'] = 'required|numeric|min:0|max:100';
            }
        }

        $request->validate($rules, [
            'aspects.required' => 'Setidaknya satu aspek penilaian wajib diisi.',
            'aspects.min' => 'Setidaknya satu aspek penilaian wajib diisi.',
            'aspects.*.name.required' => 'Nama aspek penilaian tidak boleh kosong.',
            'aspects.*.score.required' => 'Nilai aspek penilaian wajib diisi.',
            'aspects.*.score.numeric' => 'Nilai aspek penilaian harus berupa angka.',
            'aspects.*.score.min' => 'Nilai minimal adalah 0.',
            'aspects.*.score.max' => 'Nilai maksimal adalah 100.',
            'score_mastery.required' => 'Nilai penguasaan materi wajib diisi.',
            'score_mastery.min' => 'Nilai minimal adalah 0.',
            'score_mastery.max' => 'Nilai maksimal adalah 100.',
            'score_report.required' => 'Nilai kualitas laporan wajib diisi.',
            'score_report.min' => 'Nilai minimal adalah 0.',
            'score_report.max' => 'Nilai maksimal adalah 100.',
            'score_attitude.required' => 'Nilai sikap dan komunikasi wajib diisi.',
            'score_attitude.min' => 'Nilai minimal adalah 0.',
            'score_attitude.max' => 'Nilai maksimal adalah 100.',
        ]);

        $feedback = $request->feedback_dosen ?? $request->catatan_dosen;
        $evaluation->catatan_dosen = $feedback;
        $evaluation->feedback_dosen = $feedback;

        $nilaiDosen = null;
        if (! $isMentorOnly) {
            $evaluation->nilai_disiplin = $evaluation->nilai_disiplin ?? 0;
            $evaluation->nilai_kinerja = $evaluation->nilai_kinerja ?? 0;
            $evaluation->nilai_laporan = $evaluation->nilai_laporan ?? 0;

            if ($request->has('aspects')) {
                $rawAspects = (array) $request->input('aspects', []);
                $cleanAspects = [];
                $scores = [];

                foreach ($rawAspects as $a) {
                    $name = trim($a['name'] ?? '');
                    if ($name !== '' && isset($a['score']) && is_numeric($a['score'])) {
                        $val = (float) $a['score'];
                        $cleanAspects[] = ['name' => $name, 'score' => $val];
                        $scores[] = $val;
                    }
                }

                if (count($scores) > 0) {
                    $nilaiDosen = round(array_sum($scores) / count($scores), 2);
                } else {
                    $nilaiDosen = 0.0;
                }

                $evaluation->dosen_aspects = $cleanAspects;
                $evaluation->score_mastery = $scores[0] ?? $nilaiDosen;
                $evaluation->score_report = $scores[1] ?? $nilaiDosen;
                $evaluation->score_attitude = $scores[2] ?? $nilaiDosen;
                $evaluation->nilai_akademik = (int) round($nilaiDosen);
                $evaluation->nilai_dosen = $nilaiDosen;
            } elseif ($request->has('custom_components') && is_array($request->custom_components)) {
                $custom = is_array($evaluation->custom_components) ? $evaluation->custom_components : [];
                $lecturerComps = [];
                $scores = [];
                foreach ($request->custom_components as $comp) {
                    if (! empty($comp['name'])) {
                        $val = isset($comp['score']) && is_numeric($comp['score']) ? (float) $comp['score'] : null;
                        $lecturerComps[] = [
                            'name' => trim($comp['name']),
                            'score' => $val,
                        ];
                        if ($val !== null) {
                            $scores[] = $val;
                        }
                    }
                }
                if (! empty($lecturerComps)) {
                    $custom['lecturer'] = $lecturerComps;
                    $evaluation->custom_components = $custom;
                    $evaluation->dosen_aspects = $lecturerComps;
                }
                $nilaiDosen = count($scores) > 0 ? round(array_sum($scores) / count($scores), 2) : 0.0;
                $evaluation->score_mastery = $scores[0] ?? $nilaiDosen;
                $evaluation->score_report = $scores[1] ?? $nilaiDosen;
                $evaluation->score_attitude = $scores[2] ?? $nilaiDosen;
                $evaluation->nilai_akademik = (int) round($nilaiDosen);
                $evaluation->nilai_dosen = $nilaiDosen;
            } else {
                $mastery = (float) $request->score_mastery;
                $report = (float) $request->score_report;
                $attitude = (float) $request->score_attitude;
                $nilaiDosen = round(($mastery + $report + $attitude) / 3, 2);

                $univ = $placement->application?->user ? app(UniversityResolver::class)->forUser($placement->application->user) : null;
                $evaluation->dosen_aspects = [
                    ['name' => $univ ? $univ->getDplComponent(1) : 'Penguasaan Materi & Relevansi CPL', 'score' => $mastery],
                    ['name' => $univ ? $univ->getDplComponent(2) : 'Kualitas Laporan Akhir Magang', 'score' => $report],
                    ['name' => $univ ? $univ->getDplComponent(3) : 'Sikap, Komunikasi & Etika Bimbingan', 'score' => $attitude],
                ];
                $evaluation->score_mastery = $mastery;
                $evaluation->score_report = $report;
                $evaluation->score_attitude = $attitude;
                $evaluation->nilai_akademik = (int) round($nilaiDosen);
                $evaluation->nilai_dosen = $nilaiDosen;
            }
        }

        // Hitung Nilai Akhir dengan Pembobotan Kampus Adaptif
        $nilaiDinas = $evaluation->nilai_pembimbing ?? 0;
        if ($isMentorOnly) {
            if ($nilaiDinas > 0) {
                $final = $nilaiDinas;
                $evaluation->final_score = $final;
                $evaluation->grade = Grade::letter($final);
            }
        } elseif ($weightMentor === 0) {
            // 100% Kampus / DPL
            if ($nilaiDosen !== null) {
                $final = $nilaiDosen;
                $evaluation->final_score = $final;
                $evaluation->grade = Grade::letter($final);
            }
        } else {
            // Dual evaluation: kedua nilai wajib ada
            if ($nilaiDinas > 0 && $nilaiDosen !== null) {
                $final = round((($weightMentor / 100) * $nilaiDinas) + (($weightLecturer / 100) * $nilaiDosen), 2);
                $evaluation->final_score = $final;
                $evaluation->grade = Grade::letter($final);
            }
        }

        $evaluation->save();

        // Cek apakah mahasiswa otomatis berstatus COMPLETED
        $placement->syncCompletionStatus();

        // Catat Audit Trail
        AuditLog::record('LECTURER_EVALUATION_SUBMIT', 'Evaluation', $evaluation->id, [
            'student_name' => $placement->application->user->name ?? '-',
            'is_mentor_only' => $isMentorOnly,
            'nilai_dosen' => $nilaiDosen,
            'final_score' => $evaluation->final_score ?? null,
            'grade' => $evaluation->grade ?? null,
        ]);

        if (! $isMentorOnly) {
            StudentNotifier::evaluationSubmitted($placement->application?->user, 'lecturer');
        }

        $successMsg = $isMentorOnly
            ? 'Catatan bimbingan Pembimbing berhasil disimpan!'
            : 'Nilai bimbingan akademik Pembimbing dan catatan berhasil disimpan!';

        return redirect()->route('lecturer.students.show', $placement->id)
            ->with('success', $successMsg);
    }

    /**
     * Verifikasi Dokumen Laporan Akhir oleh DPL (APPROVED / REVISION)
     */
    public function updateFinalReportStatus(Request $request, $placementId)
    {
        $placement = $this->getAuthorizedPlacement($placementId);

        $request->validate([
            'status' => 'required|in:approved,revision,rejected,pending',
            'feedback' => 'nullable|required_if:status,revision,rejected|string|max:1500',
        ]);

        // Laporan yang sudah mengantar mahasiswa lulus tidak boleh diubah lagi: mengembalikannya ke revisi
        // akan mengunci ulang sertifikat yang sudah terbit.
        if ($placement->application?->statusValue() === 'completed') {
            return redirect()->back()->with('error', 'Laporan akhir tidak dapat diubah karena magang sudah dinyatakan selesai.');
        }

        // Hanya naskah yang benar-benar diunggah mahasiswa yang bisa ditinjau. Sebelumnya persetujuan di sini
        // membuat laporan kosong berstatus disetujui, sehingga syarat laporan terlewati.
        $finalReport = FinalReport::where('placement_id', $placement->id)->first();
        if (! $finalReport || empty($finalReport->file_path) || basename((string) $finalReport->file_path) === 'default.pdf') {
            return redirect()->back()->with('error', 'Peserta Magang belum mengunggah naskah laporan akhir, sehingga belum ada yang dapat ditinjau.');
        }

        $finalReport->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        // Cek jika evaluasi dinas & dosen sudah lengkap dan laporan di-ACC -> otomatis status COMPLETED
        $placement->syncCompletionStatus();

        // Catat Audit Trail
        AuditLog::record('LECTURER_REPORT_APPROVAL', 'FinalReport', $finalReport->id, [
            'student_name' => $placement->application->user->name ?? '-',
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        if (in_array($request->status, ['approved', 'revision', 'rejected'], true)) {
            StudentNotifier::finalReportReviewed($placement->application?->user, 'lecturer', $request->status, $request->feedback);
        }

        $statusLabel = $request->status === 'approved' ? 'disetujui (ACC)' : 'diminta perbaikan (Revisi)';

        return redirect()->back()->with('success', "Status laporan akhir peserta magang berhasil {$statusLabel}!");
    }

    /**
     * Cetak Berita Acara & Lembar Penilaian DPL Resmi (BAP Print-Ready)
     */
    public function printGradeSheet($placementId)
    {
        $placement = $this->getAuthorizedPlacement($placementId);
        $placement->ensureCertificateHash();

        $student = $placement->application->user;
        $profile = $student->studentProfile;
        $unit = $placement->application->unit;
        $agencyProfile = $unit?->agencyProfile ?? $placement->agencyProfile;
        $mentor = $placement->mentor ?? $placement->pembimbing;
        $dosen = $placement->academicAdvisor ?? Auth::user();
        $evaluation = $placement->evaluation;
        $finalReport = $placement->finalreport;
        $consultations = $placement->academicConsultations;

        $univ = $evaluation?->getUniversity();
        if (! $univ && $student) {
            $univ = app(UniversityResolver::class)->forUser($student);
        }

        $policy = EvaluationPolicy::for($univ, $placement);
        $scheme = $policy->scheme;
        $weightMentor = $policy->weightMentor;
        $weightLecturer = $policy->weightLecturer;

        return view('lecturer.grade-sheet', compact(
            'placement',
            'student',
            'profile',
            'unit',
            'agencyProfile',
            'mentor',
            'dosen',
            'evaluation',
            'finalReport',
            'consultations',
            'univ',
            'scheme',
            'weightMentor',
            'weightLecturer'
        ));
    }
}
