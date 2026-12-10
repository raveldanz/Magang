<?php

namespace Tests\Feature\Settings;

use App\Support\PgDumpLocator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PostgresOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_indeks_tabel_yang_terus_bertambah_terpasang(): void
    {
        $this->assertTrue(Schema::hasIndex('system_notifications', ['user_id', 'read_at']));
        $this->assertTrue(Schema::hasIndex('audit_logs', ['user_id']));
        $this->assertTrue(Schema::hasIndex('audit_logs', ['created_at']));
        $this->assertTrue(Schema::hasIndex('certificates', ['placement_id']));
        $this->assertTrue(Schema::hasIndex('application_documents', ['application_id']));
        $this->assertTrue(Schema::hasIndex('chat_messages', ['sender_id']));
        $this->assertTrue(Schema::hasIndex('users', ['unit_id']));
    }

    public function test_lokasi_pg_dump_dari_env_dipakai_lebih_dulu(): void
    {
        $fake = storage_path('framework/testing/pg_dump_palsu.exe');
        File::ensureDirectoryExists(dirname($fake));
        File::put($fake, '');

        try {
            config(['database.connections.pgsql.dump_binary' => $fake]);
            $this->assertSame($fake, PgDumpLocator::find());

            config(['database.connections.pgsql.dump_binary' => $fake.'.tidak-ada']);
            $this->assertNotSame($fake.'.tidak-ada', PgDumpLocator::find());
        } finally {
            File::delete($fake);
        }
    }

    public function test_cadangan_postgresql_gagal_bila_pg_dump_gagal(): void
    {
        $binary = tempnam(sys_get_temp_dir(), 'magang-pg-dump-');
        $file = storage_path('app/backups/cadangan_uji_pg_dump_gagal.sql');
        File::ensureDirectoryExists(dirname($file));
        File::put($file, 'cadangan lama');

        try {
            config(['database.connections.pgsql.dump_binary' => $binary]);
            Process::fake(fn () => Process::result(errorOutput: 'pg_dump gagal', exitCode: 1));
            DB::setDefaultConnection('pgsql');
            $this->artisan('db:export-sql', ['--filename' => basename($file)])->assertFailed();
            $this->assertSame('cadangan lama', File::get($file));
        } finally {
            DB::setDefaultConnection('sqlite');
            File::delete([$file, $binary]);
        }
    }

    public function test_rollback_indeks_mempertahankan_indeks_yang_sudah_ada(): void
    {
        $migration = require database_path('migrations/2026_12_10_020000_add_performance_indexes.php');
        $migration->down();
        Schema::table('audit_logs', function ($table): void {
            $table->index('user_id', 'audit_logs_user_id_index');
            $table->index('created_at', 'audit_logs_legacy_date_index');
        });

        $migration->up();
        $this->assertTrue(Schema::hasIndex('system_notifications', ['user_id', 'read_at']));
        $migration->down();

        $this->assertTrue(Schema::hasIndex('audit_logs', 'audit_logs_user_id_index'));
        $this->assertTrue(Schema::hasIndex('audit_logs', 'audit_logs_legacy_date_index'));
        $this->assertFalse(Schema::hasIndex('system_notifications', ['user_id', 'read_at']));
    }

    public function test_perampingan_zip_hanya_membuang_berkas_yang_tidak_dirujuk(): void
    {
        $root = storage_path('framework/testing/zip-uji');
        File::deleteDirectory($root);
        foreach (['database', 'app', 'storage/app/public/logos', 'storage/app/private/bukti', 'public/images'] as $dir) {
            File::ensureDirectoryExists($root.'/'.$dir);
        }

        $pdo = new \PDO('sqlite:'.$root.'/database/database.sqlite');
        $pdo->exec('CREATE TABLE agencies (id INTEGER, logo TEXT)');
        $pdo->exec("INSERT INTO agencies VALUES (1, 'logos/dirujuk-db.png')");
        $pdo = null;
        File::put($root.'/app/Contoh.php', "<?php // asset('images/dirujuk-kode.svg')");

        File::put($root.'/storage/app/public/logos/dirujuk-db.png', 'a');
        File::put($root.'/public/images/dirujuk-kode.svg', 'b');
        File::put($root.'/storage/app/private/bukti/tangkapan-uji.png', 'c');
        File::put($root.'/storage/app/private/bukti/.gitignore', '*');

        try {
            $result = Process::run([PHP_BINARY, base_path('scripts/demo_prune_storage.php'), $root]);

            $this->assertTrue($result->successful(), $result->errorOutput());
            $this->assertStringContainsString('1 berkas tidak terpakai dibuang', $result->output());
            $this->assertFileExists($root.'/storage/app/public/logos/dirujuk-db.png');
            $this->assertFileExists($root.'/public/images/dirujuk-kode.svg');
            $this->assertFileExists($root.'/storage/app/private/bukti/.gitignore');
            $this->assertFileDoesNotExist($root.'/storage/app/private/bukti/tangkapan-uji.png');
        } finally {
            File::deleteDirectory($root);
        }
    }
}
