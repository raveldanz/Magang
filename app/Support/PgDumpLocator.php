<?php

namespace App\Support;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Process;

/**
 * Mencari program pg_dump untuk cadangan PostgreSQL lengkap (struktur + data).
 * Gunakan PG_DUMP_PATH bila ditentukan. Jika tidak, periksa PATH dan folder pemasangan
 * umum lalu pilih versi mayor yang sama dengan server, bila tersedia.
 */
final class PgDumpLocator
{
    public static function find(?Connection $connection = null): ?string
    {
        $configured = trim((string) ($connection?->getConfig('dump_binary') ?? config('database.connections.pgsql.dump_binary')), " \"'");
        if ($configured !== '' && is_file($configured)) {
            return $configured;
        }

        $windows = PHP_OS_FAMILY === 'Windows';
        $lookup = Process::timeout(10)->run($windows ? ['where', 'pg_dump'] : ['which', 'pg_dump']);
        $found = $lookup->successful() ? (preg_split('/\R/', trim($lookup->output())) ?: []) : [];

        $patterns = $windows
            ? [
                'C:\\Program Files\\PostgreSQL\\*\\bin\\pg_dump.exe',
                'C:\\Program Files (x86)\\PostgreSQL\\*\\bin\\pg_dump.exe',
                'C:\\pgsql\\bin\\pg_dump.exe',
            ]
            : ['/usr/lib/postgresql/*/bin/pg_dump', '/usr/pgsql-*/bin/pg_dump', '/opt/homebrew/bin/pg_dump', '/usr/local/bin/pg_dump'];

        foreach ($patterns as $pattern) {
            array_push($found, ...(glob($pattern) ?: []));
        }

        $serverVersion = $connection === null ? null : (int) $connection->getServerVersion();
        $compatible = [];
        foreach (array_unique($found) as $path) {
            if (! is_file($path)) {
                continue;
            }

            $result = Process::timeout(10)->run([$path, '--version']);
            if ($result->successful() && preg_match('/\(PostgreSQL\)\s+(\d+)/', $result->output(), $version)) {
                $major = (int) $version[1];
                if ($serverVersion === null || $major >= $serverVersion) {
                    $compatible[$major] ??= $path;
                }
            }
        }
        $serverVersion === null ? krsort($compatible) : ksort($compatible);

        return reset($compatible) ?: null;
    }
}
