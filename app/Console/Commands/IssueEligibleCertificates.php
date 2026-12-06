<?php

namespace App\Console\Commands;

use App\Models\Placement;
use App\Services\CertificateIssuance;
use App\Support\RoleWorkflow;
use App\Support\Setting;
use Illuminate\Console\Command;

class IssueEligibleCertificates extends Command
{
    protected $signature = 'certificates:issue-eligible';

    protected $description = 'Terbitkan sertifikat otomatis untuk peserta yang memenuhi syarat';

    public function handle(CertificateIssuance $issuance): int
    {
        if (Setting::get(RoleWorkflow::CERTIFICATE_AUTO_ISSUE) !== true) {
            return self::SUCCESS;
        }

        Placement::query()->whereDoesntHave('certificate')
            ->whereHas('application', fn ($query) => $query->where('status', 'completed'))
            ->whereHas('evaluation')->whereHas('logbooks')
            ->select('id')->chunkById(100, function ($placements) use ($issuance): void {
                foreach ($placements as $placement) {
                    $issuance->issue($placement->id, automatic: true);
                }
            });

        return self::SUCCESS;
    }
}
