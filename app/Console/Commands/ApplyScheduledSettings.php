<?php

namespace App\Console\Commands;

use App\Services\Settings\SystemSettings;
use Illuminate\Console\Command;

class ApplyScheduledSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'settings:apply-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menerapkan revisi pengaturan sistem terjadwal yang sudah jatuh tempo';

    /**
     * Execute the console command.
     */
    public function handle(SystemSettings $settings): int
    {
        $applied = $settings->applyDue();

        $this->info("Revisi pengaturan terjadwal diterapkan: {$applied}.");

        return Command::SUCCESS;
    }
}
