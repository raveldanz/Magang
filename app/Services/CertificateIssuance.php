<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\CertificateTheme;
use App\Models\Placement;
use App\Services\Documents\DocumentSettingsResolver;
use App\Support\RoleWorkflow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CertificateIssuance
{
    public function issue(int $placementId, bool $automatic = false): ?Certificate
    {
        return DB::transaction(function () use ($placementId, $automatic): ?Certificate {
            $placement = Placement::query()->lockForUpdate()->findOrFail($placementId);
            $application = $placement->application;
            $application?->setRelation('placement', $placement);
            if (! $application?->isCertificateEligible()) {
                return null;
            }

            $certificate = $placement->certificate;
            if ($certificate) {
                return $certificate;
            }

            $year = $application->end_date ? (int) date('Y', strtotime($application->end_date)) : (int) date('Y');
            $theme = CertificateTheme::getActive($year);
            $number = $placement->certificate_number ?: $theme->formatNumber(str_pad($placement->id, 4, '0', STR_PAD_LEFT), $year);
            if (empty($placement->certificate_number) || empty($placement->certificate_hash)) {
                $placement->update([
                    'certificate_number' => $number,
                    'certificate_hash' => $placement->certificate_hash ?: Str::random(32),
                ]);
            }

            $requiresApproval = RoleWorkflow::certificateApprovalRequired();
            $certificate = $placement->certificate()->create([
                'certificate_number' => $number,
                'file_path' => 'certificates/'.str_replace('/', '_', $number).'.pdf',
                'approval_status' => $requiresApproval ? 'waiting_approval' : 'approved',
                'issued_at' => now()->toDateString(),
                'approved_at' => $requiresApproval ? null : now(),
            ]);
            if (! $requiresApproval && $placement->getConnection()->getSchemaBuilder()->hasTable('document_snapshots')) {
                app(DocumentSettingsResolver::class)->capture($placement, 'sertifikat', $certificate->issued_at ?? now());
            }
            AuditLog::record('CERTIFICATE_ISSUED', 'Certificate', $certificate->id, [
                'placement_id' => $placement->id,
                'automatic' => $automatic,
                'status' => $certificate->approval_status,
            ]);

            if ($requiresApproval) {
                DB::afterCommit(fn () => rescue(fn () => NotificationService::notifySupervisorForCertificate($certificate)));
            }

            return $certificate;
        });
    }
}
