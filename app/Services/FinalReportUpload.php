<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\FinalReport;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\FinalReportPolicy;
use App\Support\SafeUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class FinalReportUpload
{
    public function __construct(private readonly FinalReportPolicy $policy) {}

    /** @param array{title?: ?string, repository_url?: ?string, file_laporan?: ?UploadedFile} $data */
    public function save(Placement $placement, User $student, array $data): ?FinalReport
    {
        $previous = null;
        $newPath = null;
        $file = $data['file_laporan'] ?? null;

        try {
            $report = DB::transaction(function () use ($placement, $student, $data, $file, &$previous, &$newPath) {
                Placement::whereKey($placement->id)->lockForUpdate()->firstOrFail();
                $previous = FinalReport::where('placement_id', $placement->id)->lockForUpdate()->first();
                if ($previous?->status === 'approved') {
                    return null;
                }

                $oldPath = $previous?->file_path ?? $previous?->final_report_path;
                if ($file === null && ($previous?->status === 'revision' || ! $oldPath)) {
                    throw ValidationException::withMessages([
                        'file_laporan' => $previous?->status === 'revision'
                            ? 'Laporan Anda diminta untuk direvisi. Unggah berkas naskah hasil perbaikan sebelum mengirim ulang.'
                            : 'File naskah laporan akhir wajib diunggah.',
                    ]);
                }

                if ($file !== null) {
                    $newPath = $this->storeFile($file, $student);
                }

                $filePath = $newPath ?? $oldPath;
                $status = $newPath !== null ? 'pending' : ($previous?->status ?? 'pending');

                return FinalReport::updateOrCreate(['placement_id' => $placement->id], [
                    'title' => $data['title'] ?? $previous?->title ?? 'Laporan Akhir Praktik Kerja Lapangan (PKL) / Magang',
                    'repository_url' => $data['repository_url'] ?? null,
                    'file_path' => $filePath,
                    'final_report_path' => $filePath,
                    'status' => $status,
                    'feedback' => $status === 'pending' ? null : $previous?->feedback,
                ]);
            });
        } catch (Throwable $exception) {
            if ($newPath !== null) {
                Storage::disk('local')->delete($newPath);
            }

            throw $exception;
        }

        if ($newPath !== null && $previous !== null) {
            $this->removeUnusedFile($previous);
        }

        return $report;
    }

    private function storeFile(UploadedFile $file, User $student): string
    {
        $ext = SafeUpload::extension($file, $this->policy->extensions());
        if ($ext === 'bin') {
            throw ValidationException::withMessages(['file_laporan' => 'Format berkas laporan akhir tidak dikenali.']);
        }

        $nim = $student->studentProfile?->nim ?? 'NIM';
        $cleanNim = preg_replace('/[^A-Za-z0-9]/', '', $nim) ?: 'NIM';
        $cleanName = Str::limit(Str::slug($student->name, '_'), 96, '') ?: 'Peserta_Magang';
        $filename = 'Laporan_Akhir_'.$cleanNim.'_'.$cleanName.'_'.Str::uuid().'.'.$ext;
        $path = $file->storeAs('final_reports', $filename, 'local');
        if ($path === false) {
            throw ValidationException::withMessages(['file_laporan' => 'Berkas laporan akhir belum tersimpan. Silakan coba kembali.']);
        }

        return $path;
    }

    private function removeUnusedFile(FinalReport $previous): void
    {
        $path = $previous->file_path ?? $previous->final_report_path;
        if (! $path || in_array(basename($path), ['default.pdf', 'sample_laporan_akhir.pdf', 'test_report.pdf'], true)
            || $this->isFileReferencedElsewhere($previous, $path)) {
            return;
        }

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        } elseif (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function isFileReferencedElsewhere(FinalReport $report, string $path): bool
    {
        return FinalReport::whereKeyNot($report->id)
            ->where(fn ($query) => $query->where('file_path', $path)->orWhere('final_report_path', $path))
            ->exists()
            || Application::where('cv_path', $path)
                ->orWhere('transcript_path', $path)
                ->orWhere('id_card_path', $path)
                ->orWhere('proposal_letter_path', $path)
                ->exists()
            || ApplicationDocument::where('file_path', $path)->exists()
            || StudentProfile::where('cv_path', $path)
                ->orWhere('transcript_path', $path)
                ->orWhere('id_card_path', $path)
                ->exists();
    }
}
