<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Support\CsvSafe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Rekap seluruh peserta untuk laporan dinas (CSV, bisa dibuka di Excel).
 * Cakupan sama dengan daftar Pengajuan: Super Admin semua instansi, Admin Dinas instansinya,
 * Admin Bidang bidangnya. Mengikuti saringan status, bidang, instansi, dan tahun mulai.
 */
class ApplicationExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $agencyId = $isSuperAdmin ? $request->integer('agency_id') ?: null : $user->agency_profile_id;

        $query = Application::query()
            ->with([
                'user:id,name,email,university',
                'user.studentProfile:id,user_id,nim,jurusan,universitas',
                'unit:id,name,agency_profile_id',
                'unit.agencyProfile:id,agency_name',
                'placement:id,application_id,mentor_id,pembimbing_id,academic_advisor_id',
                'placement.certificate:id,placement_id,approval_status,issued_at',
                'placement.mentor:id,name',
                'placement.pembimbing:id,name',
                'placement.academicAdvisor:id,name',
                'placement.evaluation',
            ])
            ->when(! $isSuperAdmin && $user->unit_id, fn ($q) => $q->where('unit_id', $user->unit_id))
            ->when(($isSuperAdmin || ! $user->unit_id) && $agencyId, fn ($q) => $q->whereHas('unit', fn ($uq) => $uq->where('agency_profile_id', $agencyId)))
            ->when($request->filled('status'), fn ($q) => $q->where('status', (string) $request->input('status')))
            ->when($request->filled('unit_id'), fn ($q) => $q->where('unit_id', $request->integer('unit_id')))
            ->when($request->filled('tahun'), fn ($q) => $q->whereYear('start_date', $request->integer('tahun')))
            ->orderBy('start_date')
            ->orderBy('id');

        AuditLog::record('APPLICATION_RECAP_EXPORT', 'Application', null, [
            'filters' => $request->only(['status', 'unit_id', 'agency_id', 'tahun']),
        ]);

        $filename = 'Rekap_Peserta_Magang_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, [
                'No', 'Nama Peserta', 'NIM/NIS', 'Email', 'Kampus/Sekolah', 'Program Studi/Jurusan',
                'Instansi', 'Bidang', 'Mentor Lapangan', 'Pembimbing Kampus/Sekolah',
                'Tanggal Mulai', 'Tanggal Selesai', 'Status', 'Nilai Akhir', 'Sertifikat Terbit',
            ]);

            $no = 1;
            foreach ($query->lazy(200) as $app) {
                $student = $app->user;
                $profile = $student?->studentProfile;
                $placement = $app->placement;
                $mentor = $placement?->mentor ?? $placement?->pembimbing;
                $final = $placement?->evaluation?->nilai_akhir;

                fputcsv($handle, CsvSafe::row([
                    $no++,
                    $student?->name ?? '-',
                    $profile?->nim ?? '-',
                    $student?->email ?? '-',
                    $profile?->universitas ?: ($student?->getAttribute('university') ?: '-'),
                    $profile?->jurusan ?? '-',
                    $app->unit?->agencyProfile?->agency_name ?? '-',
                    $app->unit?->name ?? '-',
                    $mentor?->name ?? '-',
                    $placement?->academicAdvisor?->name ?? '-',
                    $app->start_date ? date('d/m/Y', strtotime((string) $app->start_date)) : '-',
                    $app->end_date ? date('d/m/Y', strtotime((string) $app->end_date)) : '-',
                    ApplicationStatus::tryFrom($app->statusValue())?->label() ?? $app->statusValue(),
                    $final > 0 ? number_format((float) $final, 2, ',', '') : '-',
                    $placement?->isCertificateApproved() ? 'Ya' : 'Belum',
                ]));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store, private']);
    }
}
