<?php

namespace App\Http\Requests\Student;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Support\EvaluationPolicy;
use App\Support\FinalReportPolicy;
use Illuminate\Foundation\Http\FormRequest;

class StoreFinalReportRequest extends FormRequest
{
    private bool $resolvedApplication = false;

    private ?Application $application = null;

    public function application(): ?Application
    {
        if (! $this->resolvedApplication) {
            $this->application = Application::with('placement.finalreport')
                ->where('user_id', $this->user()->id)
                ->whereNotIn('status', ['rejected', 'resigned'])
                ->whereHas('placement')
                ->latest()
                ->first();
            $this->resolvedApplication = true;
        }

        return $this->application;
    }

    public function rules(FinalReportPolicy $policy): array
    {
        $placement = $this->application()?->placement;
        $report = $placement?->finalreport;
        if (! $placement
            || (EvaluationPolicy::dplEnabled() && empty($placement->academic_advisor_id) && empty($placement->pembimbing_id))
            || $this->isCompletedWithoutReportRequirement()
            || $report?->status === 'approved') {
            return [];
        }

        $required = empty($report?->file_path ?? $report?->final_report_path) || $report?->status === 'revision';

        return [
            'title' => 'nullable|string|max:255',
            'repository_url' => 'nullable|url|max:255',
            'file_laporan' => $policy->rules($required),
        ];
    }

    public function isCompletedWithoutReportRequirement(): bool
    {
        $application = $this->application();

        return $application?->status === ApplicationStatus::COMPLETED && ! $application->completionReportRequired();
    }

    public function messages(): array
    {
        $policy = app(FinalReportPolicy::class);
        $revision = $this->application()?->placement?->finalreport?->status === 'revision';

        return [
            'file_laporan.required' => $revision
                ? 'Laporan Anda diminta untuk direvisi. Unggah berkas naskah hasil perbaikan sebelum mengirim ulang.'
                : 'File naskah laporan akhir wajib diunggah.',
            'file_laporan.mimes' => 'Format file naskah laporan akhir harus berupa '.$policy->formatLabel().'.',
            'file_laporan.max' => 'Ukuran file naskah laporan akhir maksimal '.$policy->maxMb().' MB.',
            'repository_url.url' => 'Format tautan repositori proyek harus berupa URL valid.',
        ];
    }
}
