<?php

namespace App\Console\Commands;

use App\Support\PgDumpLocator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class ExportDatabaseSql extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:export-sql 
                            {--filename= : Nama berkas output SQL}
                            {--data-only : Hanya ekspor data tabel tanpa DDL create table}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ekspor database PostgreSQL ke berkas SQL terstruktur yang siap diimpor ke server produksi';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $driver = DB::getDriverName();
        $this->info("Menyiapkan ekspor database [Driver: {$driver}]...");

        $fileName = $this->option('filename') ?: "sip_magang_{$driver}_dump_".now()->format('Y-m-d_His').'.sql';
        if (! str_ends_with($fileName, '.sql')) {
            $fileName .= '.sql';
        }
        if (preg_match('/^[A-Za-z0-9_.-]+\.sql\z/', $fileName) !== 1 || str_contains($fileName, '..')) {
            $this->error('Nama berkas cadangan tidak sah.');

            return Command::FAILURE;
        }

        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir, 0700);
        $outputPath = $backupDir.DIRECTORY_SEPARATOR.$fileName;
        $temporaryPath = tempnam($backupDir, 'export-');
        if ($temporaryPath === false) {
            $this->error('Gagal membuat berkas sementara untuk cadangan.');

            return Command::FAILURE;
        }

        try {
            if ($driver === 'pgsql') {
                if (! $this->exportPostgres($temporaryPath)) {
                    return Command::FAILURE;
                }
            } elseif ($driver === 'sqlite') {
                DB::transaction(fn () => $this->exportViaPhpGenerator($temporaryPath));
            } else {
                $this->error("Driver {$driver} tidak didukung untuk cadangan.");

                return Command::FAILURE;
            }

            clearstatcache(true, $temporaryPath);
            if (File::size($temporaryPath) === 0 || ! File::move($temporaryPath, $outputPath)) {
                $this->error('Berkas cadangan kosong atau gagal disimpan.');

                return Command::FAILURE;
            }
        } catch (Throwable $exception) {
            report($exception);
            $this->error('Cadangan database gagal dibuat. Periksa log aplikasi.');

            return Command::FAILURE;
        } finally {
            if (File::exists($temporaryPath)) {
                File::delete($temporaryPath);
            }
        }

        $this->info('Ekspor database berhasil!');
        $this->info("Lokasi berkas: {$outputPath} (".round(File::size($outputPath) / 1024, 2).' KB)');
        if ($driver === 'pgsql') {
            $this->renderServerImportInstructions($fileName, $outputPath);
        }

        return Command::SUCCESS;
    }

    private function exportPostgres(string $outputPath): bool
    {
        $connection = DB::connection();
        $pgDump = PgDumpLocator::find($connection);
        if ($pgDump === null) {
            $this->error('Cadangan PostgreSQL memerlukan pg_dump. Pasang versi yang kompatibel dan isi PG_DUMP_PATH bila diperlukan.');

            return false;
        }

        $command = [
            $pgDump, '--no-password', '--no-owner', '--no-privileges', '--format=plain',
            '--host', (string) $connection->getConfig('host'),
            '--port', (string) $connection->getConfig('port'),
            '--username', (string) $connection->getConfig('username'),
            '--file', $outputPath,
            '--dbname', (string) $connection->getConfig('database'),
        ];
        if ($this->option('data-only')) {
            $command[] = '--data-only';
        }

        $result = Process::env([
            'PGPASSWORD' => (string) $connection->getConfig('password'),
            'PGSSLMODE' => (string) ($connection->getConfig('sslmode') ?: 'prefer'),
        ])->timeout(900)->run($command);

        if (! $result->successful()) {
            $this->error('pg_dump gagal: '.trim($result->errorOutput()));
        }

        return $result->successful();
    }

    /**
     * Generator SQL mandiri menggunakan koneksi PDO Laravel
     */
    protected function exportViaPhpGenerator(string $outputPath): void
    {
        $handle = fopen($outputPath, 'w');
        if (! $handle) {
            throw new RuntimeException('Gagal membuka berkas sementara untuk cadangan.');
        }

        fwrite($handle, "-- =====================================================\n");
        fwrite($handle, "-- SIP-MAGANG DATABASE EXPORT\n");
        fwrite($handle, '-- Tanggal Ekspor: '.date('Y-m-d H:i:s')."\n");
        fwrite($handle, '-- Driver: '.DB::getDriverName()."\n");
        fwrite($handle, "-- =====================================================\n\n");
        fwrite($handle, "PRAGMA foreign_keys = OFF;\nBEGIN TRANSACTION;\n\n");

        $tables = Schema::getTableListing(schemaQualified: false);

        // Abaikan tabel sementara/cache
        $ignored = ['sessions', 'cache', 'cache_locks', 'jobs', 'failed_jobs', 'job_batches'];

        foreach ($tables as $table) {
            if (in_array($table, $ignored, true)) {
                continue;
            }

            $count = DB::table($table)->count();
            if ($count === 0) {
                continue;
            }

            fwrite($handle, "-- -----------------------------------------------------\n");
            fwrite($handle, "-- Data untuk tabel: {$table} ({$count} baris)\n");
            fwrite($handle, "-- -----------------------------------------------------\n");

            DB::table($table)->orderBy(DB::raw('1'))->chunk(200, function ($rows) use ($handle, $table) {
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $columns = array_keys($rowArray);
                    $escapedCols = array_map(fn ($c) => '"'.str_replace('"', '""', $c).'"', $columns);

                    $values = [];
                    foreach ($rowArray as $val) {
                        if ($val === null) {
                            $values[] = 'NULL';
                        } elseif (is_bool($val)) {
                            $values[] = $val ? 'TRUE' : 'FALSE';
                        } elseif (is_numeric($val) && ! is_string($val)) {
                            $values[] = $val;
                        } else {
                            $escaped = str_replace("'", "''", (string) $val);
                            $values[] = "'{$escaped}'";
                        }
                    }

                    $colList = implode(', ', $escapedCols);
                    $valList = implode(', ', $values);
                    fwrite($handle, "INSERT INTO \"{$table}\" ({$colList}) VALUES ({$valList}) ON CONFLICT DO NOTHING;\n");
                }
            });

            fwrite($handle, "\n");
        }

        fwrite($handle, "COMMIT;\nPRAGMA foreign_keys = ON;\n");
        fclose($handle);
    }

    /**
     * Tampilkan panduan cara impor berkas ke server
     */
    protected function renderServerImportInstructions(string $fileName, string $fullPath): void
    {
        $this->newLine();
        $this->line('=========================================================');
        $this->info('PANDUAN EKSPOR / IMPOR DATABASE KE SERVER PRODUKSI:');
        $this->line('=========================================================');
        $this->line('1. Salin berkas backup ini ke server via SCP / SFTP:');
        $this->comment("   scp \"{$fullPath}\" user@server-ip:/var/www/backups/{$fileName}");
        $this->newLine();
        $this->line($this->option('data-only')
            ? '2. Impor data ke database terpisah dengan struktur tabel yang sesuai:'
            : '2. Uji pemulihan berkas SQL di database kosong yang terpisah:');
        $this->comment("   psql -X -v ON_ERROR_STOP=1 --single-transaction -h 127.0.0.1 -U nama_user_db -d nama_database_pulih -f /var/www/backups/{$fileName}");
        $this->newLine();
        $this->line('3. Bersihkan cache di server setelah impor selesai:');
        $this->comment('   php artisan optimize:clear && php artisan app:health');
        $this->line('=========================================================');
    }
}
