<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Logbook;
use App\Support\RoleWorkflow;
use App\Support\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ApproveOverdueLogbooks extends Command
{
    protected $signature = 'logbooks:approve-overdue';

    protected $description = 'Setujui pemeriksaan lapangan logbook yang melewati tenggat aktif';

    public function handle(): int
    {
        if (Setting::get(RoleWorkflow::LOGBOOK_AUTO_APPROVE) !== true) {
            return self::SUCCESS;
        }

        $days = (int) Setting::get(RoleWorkflow::LOGBOOK_REVIEW_DAYS);
        $cutoff = now()->subDays($days);
        $pending = Logbook::query()
            ->where('status', 'pending')
            ->where(fn ($query) => $query->whereNull('lecturer_status')->orWhereIn('lecturer_status', ['pending', 'approved']))
            ->where('updated_at', '<=', $cutoff)
            ->whereHas('placement.application', fn ($query) => $query->where('status', 'active'));

        (clone $pending)->select('id')->chunkById(100, function ($entries) use ($pending, $days): void {
            foreach ($entries as $entry) {
                DB::transaction(function () use ($entry, $pending, $days): void {
                    $count = (clone $pending)->whereKey($entry->id)->update(['status' => 'approved']);
                    if ($count === 1) {
                        AuditLog::record('LOGBOOK_FIELD_AUTO_APPROVE', 'Logbook', $entry->id, ['tenggat_hari' => $days]);
                    }
                });
            }
        });

        return self::SUCCESS;
    }
}
