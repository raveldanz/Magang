<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\CertificateTheme;
use App\Models\Placement;
use App\Models\University;
use App\Services\Documents\DocumentSettings;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\UniversityResolver;
use App\Support\PublicUrl;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateController extends Controller
{
    /**
     * Helper untuk mengambil data placement & otorisasi sertifikat
     */
    public static function getCertificateData($id, $user = null)
    {
        if (! $user) {
            $user = Auth::user();
        }

        $application = null;
        $placement = null;

        $isNumeric = is_numeric($id);

        // 1. Jika user adalah Mahasiswa:
        if ($user && $user->role === 'mahasiswa') {
            if ($isNumeric) {
                // Coba cari placement milik mahasiswa yang sesuai
                $placement = Placement::with([
                    'application.user.studentProfile',
                    'application.unit.agencyProfile',
                    'mentor',
                    'pembimbing',
                    'academicAdvisor',
                    'dosen',
                    'evaluation',
                    'finalreport',
                ])->where('id', (int) $id)
                    ->whereHas('application', function ($aq) use ($user) {
                        $aq->where('user_id', $user->id);
                    })->first();

                if ($placement) {
                    $application = $placement->application;
                } else {
                    // Coba cari berdasarkan application_id milik mahasiswa ini
                    $application = Application::with([
                        'user.studentProfile',
                        'unit.agencyProfile',
                        'placement.mentor',
                        'placement.pembimbing',
                        'placement.academicAdvisor',
                        'placement.dosen',
                        'placement.evaluation',
                        'placement.finalreport',
                    ])->where('user_id', $user->id)
                        ->where(function ($q) use ($id) {
                            $q->where('id', (int) $id)
                                ->orWhereHas('placement', function ($pq) use ($id) {
                                    $pq->where('id', (int) $id);
                                });
                        })->first();

                    if ($application) {
                        $placement = $application->placement;
                    }
                }
            }

            // Fallback: Ambil aplikasi terbaru milik mahasiswa ini jika ID tidak cocok atau bukan angka
            if (! $application) {
                $application = Application::with([
                    'user.studentProfile',
                    'unit.agencyProfile',
                    'placement.mentor',
                    'placement.pembimbing',
                    'placement.academicAdvisor',
                    'placement.dosen',
                    'placement.evaluation',
                    'placement.finalreport',
                ])->where('user_id', $user->id)->latest()->first();

                if ($application) {
                    $placement = $application->placement;
                }
            }
        } else {
            // 2. Untuk Admin Dinas, Super Admin, Dosen, atau Mentor:
            if ($isNumeric) {
                // Coba cari berdasarkan placement_id
                $placement = Placement::with([
                    'application.user.studentProfile',
                    'application.unit.agencyProfile',
                    'mentor',
                    'pembimbing',
                    'academicAdvisor',
                    'dosen',
                    'evaluation',
                    'finalreport',
                ])->find((int) $id);

                if ($placement && $placement->application) {
                    $application = $placement->application;
                } else {
                    // Coba cari berdasarkan application_id
                    $application = Application::with([
                        'user.studentProfile',
                        'unit.agencyProfile',
                        'placement.mentor',
                        'placement.pembimbing',
                        'placement.academicAdvisor',
                        'placement.dosen',
                        'placement.evaluation',
                        'placement.finalreport',
                    ])->find((int) $id);

                    if ($application) {
                        $placement = $application->placement;
                    }
                }
            }
        }

        if (! $application) {
            abort(404, 'Data pengajuan magang / sertifikat tidak ditemukan.');
        }

        // Otorisasi: Mahasiswa pemilik, DPL, Mentor, Admin Dinas, Super Admin, Supervisor, atau Universitas
        $isOwner = ($user && $user->id === $application->user_id);
        $isSuperAdmin = ($user?->isSuperAdmin() ?? false);
        $isSupervisor = ($user?->isSupervisor() ?? false);
        $isAgencyAdmin = ($user && $user->role === 'admin' && ($user->agency_profile_id === null || $user->agency_profile_id === $application->unit?->agency_profile_id));
        $isAdvisor = ($placement && ($placement->academic_advisor_id === $user?->id || $placement->mentor_id === $user?->id || $placement->pembimbing_id === $user?->id));
        $isUnivAdmin = ($user && $user->role === 'universitas' && ($user->university_id === $application->user?->university_id || $user->university_id === optional($application->user?->studentProfile)->university_id));

        if (! $isOwner && ! $isSuperAdmin && ! $isSupervisor && ! $isAgencyAdmin && ! $isAdvisor && ! $isUnivAdmin) {
            abort(403, 'Akses Ditolak: Anda tidak berhak melihat atau mengunduh sertifikat ini.');
        }

        // Certificate Gate: E-Sertifikat hanya terbit bila evaluasi mentor lengkap, laporan akhir ACC,
        // dan status magang COMPLETED. Bila belum, tampilkan halaman penjelasan (bukan sertifikat).
        if ($placement) {
            $application->setRelation('placement', $placement);
        }
        $blockers = $application->certificateBlockers();

        // Cek pengesahan Atasan (Double ACC): Mahasiswa, Dosen, dan Mitra Kampus hanya bisa mengunduh jika sudah disahkan oleh Atasan
        $certRecord = Certificate::where('placement_id', $placement?->id)->first();
        // Tanpa rekaman pun tetap terkunci: sebelumnya mahasiswa bisa membuka sertifikat selama Admin belum
        // menerbitkannya, sehingga pengesahan Atasan terlewati.
        if (($isOwner || $isAdvisor || $isUnivAdmin) && $blockers === []) {
            if (! $certRecord) {
                $blockers[] = 'Sertifikat magang belum diterbitkan oleh Admin Dinas. Setelah diterbitkan, sertifikat masih perlu disahkan (ACC) oleh Atasan sebelum dapat dibuka.';
            } elseif ($certRecord->approval_status !== 'approved') {
                $blockers[] = 'Sertifikat magang telah diterbitkan oleh Admin dan saat ini sedang dalam proses pengesahan (ACC) oleh Atasan (Tim Kerja Umum dan Kepegawaian Dispusip).';
            }
        }

        if (! $isSupervisor && ! $isSuperAdmin && ! $isAgencyAdmin && $blockers !== []) {
            throw new HttpResponseException(response()->view('certificates.locked', [
                'application' => $application,
                'blockers' => $blockers,
                'viewer' => $user,
            ], 403));
        }

        // Cek evaluasi kelulusan
        $eval = $placement?->evaluation;
        $finalReport = $placement?->finalreport;

        // Ambil profil instansi
        $agencyProfile = $application->unit?->agencyProfile
            ?? AgencyProfile::first();

        $student = $application->user;
        $profile = $student?->studentProfile;
        $mentor = $placement ? ($placement->mentor ?? $placement->pembimbing) : null;
        $dosen = $placement ? ($placement->academicAdvisor ?? $placement->dosen) : null;

        // Cari Perguruan Tinggi secara aman
        $university = null;
        if ($profile?->university_id) {
            $university = University::find($profile->university_id);
        }
        if (! $university && $student?->university_id) {
            $university = University::find($student->university_id);
        }
        if (! $university && $student) {
            $university = app(UniversityResolver::class)->forUser($student);
        }

        // Nomor Registrasi Sertifikat, Tema Tahunan & Hash Verifikasi Publik
        $year = Carbon::now()->format('Y');
        if ($application && $application->end_date) {
            $year = Carbon::parse($application->end_date)->format('Y');
        }

        $theme = CertificateTheme::getActive((int) $year);
        $paddedId = str_pad($placement ? $placement->id : $application->id, 4, '0', STR_PAD_LEFT);

        if ($placement) {
            $dirty = false;
            if (empty($placement->certificate_hash)) {
                $placement->certificate_hash = Str::random(32);
                $dirty = true;
            }
            if (empty($placement->certificate_number)) {
                $placement->certificate_number = $theme->formatNumber($paddedId, (int) $year);
                $dirty = true;
            }
            if ($dirty) {
                $placement->save();
            }
        }

        $regNumber = $placement?->certificate_number ?: $theme->formatNumber($paddedId, (int) $year);
        $certificateHash = $placement?->certificate_hash;
        // QR selalu memakai hash acak (bukan ID angka) agar sertifikat lain tidak bisa ditebak
        $verifyCertificateUrl = $certificateHash ? PublicUrl::route('verify.certificate', $certificateHash) : null;

        // QR dibuat lokal (SVG) — dengan error correction H (High) agar logo pemkot di tengah tetap terbaca akurat
        $qrSvg = null;
        if ($verifyCertificateUrl && class_exists(QrCode::class)) {
            try {
                $qrSvg = (string) QrCode::size(300)->errorCorrection('H')->margin(1)->color(0, 0, 0)->backgroundColor(255, 255, 255)->generate($verifyCertificateUrl);
            } catch (\Throwable $e) {
                $qrSvg = null;
            }
        }
        // Tanpa layanan QR eksternal: bila QR lokal gagal dibuat, halaman menampilkan tautan & kode verifikasi saja.
        $qrVerifyUrl = null;

        $doc = $placement
            ? app(DocumentSettingsResolver::class)->forCertificate($placement)
            : DocumentSettings::legacy('sertifikat');

        return compact(
            'application',
            'placement',
            'agencyProfile',
            'theme',
            'student',
            'profile',
            'mentor',
            'dosen',
            'university',
            'eval',
            'finalReport',
            'regNumber',
            'certificateHash',
            'verifyCertificateUrl',
            'qrVerifyUrl',
            'qrSvg',
            'doc'
        );
    }

    /**
     * Tampilkan E-Sertifikat Resmi Format Cetak / Preview A4 Landscape
     */
    public function show($id)
    {
        $data = self::getCertificateData($id, Auth::user());

        AuditLog::record('CERTIFICATE_VIEW', 'Application', $data['application']->id, [
            'student_name' => $data['student']->name,
            'reg_number' => $data['regNumber'],
        ]);

        return view('certificates.internship_certificate', $data);
    }

    /**
     * Unduh Dokumen PDF / Cetak E-Sertifikat
     */
    public function download($id)
    {
        $data = self::getCertificateData($id, Auth::user());

        AuditLog::record('CERTIFICATE_DOWNLOAD', 'Application', $data['application']->id, [
            'student_name' => $data['student']->name,
            'reg_number' => $data['regNumber'],
        ]);

        return view('certificates.internship_certificate', $data);
    }
}
