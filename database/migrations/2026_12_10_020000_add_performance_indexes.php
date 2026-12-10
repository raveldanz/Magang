<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Indeks untuk kolom yang sering dipakai menyaring data tetapi belum berindeks.
 * PostgreSQL tidak membuat indeks otomatis untuk foreign key, sehingga tabel yang terus bertambah
 * (notifikasi, log audit, chat) makin lambat dibaca dari tahun ke tahun tanpa indeks ini.
 * Khusus PostgreSQL: indeks trigram (pg_trgm) untuk pencarian kampus/sekolah dengan ILIKE '%kata%'.
 */
return new class extends Migration
{
    /** @var array<string, array<int, array<int, string>>> */
    private const INDEXES = [
        'system_notifications' => [['user_id', 'read_at'], ['target_role']],
        'certificates' => [['placement_id']],
        'application_documents' => [['application_id']],
        'audit_logs' => [['user_id'], ['created_at']],
        'chat_messages' => [['sender_id']],
        'users' => [['unit_id']],
        'academic_consultations' => [['academic_advisor_id']],
        'project_likes' => [['user_id']],
        'project_comments' => [['user_id']],
        'project_comment_likes' => [['user_id']],
        'system_feedbacks' => [['user_id']],
        'internship_reminder_deliveries' => [['user_id']],
    ];

    private const TRIGRAM_COLUMNS = ['name', 'acronym', 'code', 'slug'];

    public function up(): void
    {
        foreach (self::INDEXES as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($indexes as $columns) {
                if (! Schema::hasColumns($table, $columns) || Schema::hasIndex($table, $columns)) {
                    continue;
                }
                $index = $this->indexName($table, $columns);
                Schema::table($table, fn (Blueprint $t) => $t->index($columns, $index));
            }
        }

        if (DB::getDriverName() === 'pgsql' && Schema::hasTable('universities')) {
            $this->createTrigramIndexes();
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql' && Schema::hasTable('universities')) {
            foreach (self::TRIGRAM_COLUMNS as $column) {
                $index = $this->indexName('universities', [$column, 'trgm']);
                DB::statement("DROP INDEX IF EXISTS \"{$index}\"");
            }
        }

        foreach (self::INDEXES as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($indexes as $columns) {
                $index = $this->indexName($table, $columns);
                if (Schema::hasIndex($table, $index)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex($index));
                }
            }
        }
    }

    /** @param list<string> $columns */
    private function indexName(string $table, array $columns): string
    {
        return $table.'_'.implode('_', $columns).'_20261210_perf_idx';
    }

    /**
     * pg_trgm adalah ekstensi bawaan PostgreSQL yang boleh dipasang pemilik database (sejak PostgreSQL 13).
     * Bila server menolak (hak akses kurang), migrasi tetap lanjut: pencarian hanya tidak dipercepat.
     * Savepoint (transaksi bersarang) menjaga transaksi migrasi tetap sehat setelah perintah yang gagal.
     */
    private function createTrigramIndexes(): void
    {
        try {
            DB::transaction(function (): void {
                DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');
                foreach (self::TRIGRAM_COLUMNS as $column) {
                    if (Schema::hasColumn('universities', $column) && ! Schema::hasIndex('universities', "universities_{$column}_trgm_index")) {
                        $index = $this->indexName('universities', [$column, 'trgm']);
                        DB::statement("CREATE INDEX IF NOT EXISTS \"{$index}\" ON universities USING gin ({$column} gin_trgm_ops)");
                    }
                }
            });
        } catch (Throwable $e) {
            Log::warning('Indeks pencarian kampus (pg_trgm) dilewati: '.$e->getMessage());
        }
    }
};
