<?php

namespace App\Observers;

use App\Models\Application;
use App\Models\DocumentSnapshot;
use App\Services\Documents\DocumentSettingsResolver;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

/**
 * Membuat salinan pengaturan dokumen surat begitu pengajuan diterima (status -> accepted/active),
 * sehingga perubahan pengaturan dokumen SETELAH surat terbit tidak pernah mengubah surat yang sudah jadi.
 */
class ApplicationLetterSnapshotObserver implements ShouldHandleEventsAfterCommit
{
    public function __construct(private DocumentSettingsResolver $resolver) {}

    public function saved(Application $application): void
    {
        if (! $application->wasChanged('status')) {
            return;
        }

        $status = $application->status instanceof \BackedEnum ? $application->status->value : $application->status;

        if (! in_array($status, ['accepted', 'active'], true)) {
            return;
        }

        try {
            $exists = DocumentSnapshot::where('documentable_type', Application::class)
                ->where('documentable_id', $application->id)
                ->where('kind', 'surat')
                ->exists();

            if (! $exists) {
                $this->resolver->capture($application, 'surat', now());
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
