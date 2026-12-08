<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Services\Security\DatabaseBackups;
use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'app:backup-database {--force : Buat cadangan walau jadwal belum tiba atau cadangan terjadwal dimatikan}';

    protected $description = 'Buat cadangan database terjadwal sesuai Pengaturan Sistem (Keamanan) dan hapus cadangan otomatis lama';

    public function handle(DatabaseBackups $backups): int
    {
        if (! $this->option('force') && ! $backups->due()) {
            $this->info('Cadangan terjadwal dimatikan atau belum waktunya.');

            return self::SUCCESS;
        }

        try {
            $name = $backups->create(automatic: true);
        } catch (\Throwable $e) {
            report($e);
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $removed = $backups->prune();
        AuditLog::record('DATABASE_BACKUP_AUTO', 'Keamanan', null, ['berkas' => $name, 'dihapus' => $removed]);
        $this->info("Cadangan dibuat: {$name}. Cadangan lama dihapus: {$removed}.");

        return self::SUCCESS;
    }
}
