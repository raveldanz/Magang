<?php

namespace App\Observers;

use App\Models\Certificate;
use App\Services\Documents\DocumentSettingsResolver;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

/**
 * Membuat salinan pengaturan dokumen sertifikat begitu disahkan (approval_status -> approved),
 * sehingga perubahan pengaturan dokumen SETELAH terbit tidak pernah mengubah sertifikat yang sudah jadi.
 */
class CertificateSnapshotObserver implements ShouldHandleEventsAfterCommit
{
    public function __construct(private DocumentSettingsResolver $resolver) {}

    public function saved(Certificate $certificate): void
    {
        if ($certificate->approval_status !== 'approved' || ! $certificate->wasChanged('approval_status')) {
            return;
        }

        try {
            $placement = $certificate->placement ?? $certificate->placement()->first();

            if ($placement) {
                $this->resolver->capture($placement, 'sertifikat', $certificate->issued_at ?? now());
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
