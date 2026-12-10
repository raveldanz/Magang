<?php

/**
 * Dipanggil scripts/make_demo_zip.ps1 pada FOLDER SALINAN zip (bukan folder kerja):
 *     php scripts/demo_prune_storage.php <folder-salinan>
 *
 * Membuang berkas di storage/app dan public/images yang namanya tidak disebut di mana pun:
 * tidak di database demo (database/database.sqlite), tidak di kode (app, resources, config, routes,
 * lang, seeder, data master), dan tidak di CSS hasil build. Yang terbuang biasanya tangkapan layar
 * uji, logo hasil uji unggah, dan tanda tangan yang tidak dirujuk data demo; berkas seperti ini bisa
 * berisi data pribadi dan hanya membesarkan zip.
 */
if ($argc < 2 || ! is_dir($argv[1])) {
    fwrite(STDERR, "Pakai: php scripts/demo_prune_storage.php <folder-salinan>\n");
    exit(2);
}
$root = rtrim(str_replace('\\', '/', $argv[1]), '/');

$haystack = [];

$sqlite = $root.'/database/database.sqlite';
if (! is_file($sqlite)) {
    fwrite(STDERR, "[GAGAL] database/database.sqlite tidak ada di folder salinan.\n");
    exit(1);
}
$pdo = new PDO('sqlite:'.$sqlite, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    $rows = $pdo->query('SELECT * FROM "'.str_replace('"', '""', $table).'"', PDO::FETCH_NUM);
    foreach ($rows as $row) {
        foreach ($row as $value) {
            if (is_string($value) && strpos($value, '.') !== false) {
                $haystack[] = $value;
            }
        }
    }
}

$codeDirs = ['app', 'resources', 'config', 'routes', 'lang', 'database/seeders', 'database/data', 'public/build', 'public/css', 'public/js'];
foreach ($codeDirs as $dir) {
    if (! is_dir($root.'/'.$dir)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if ($file->isFile() && preg_match('/\.(php|js|css|json|csv|txt|svg|html|md)$/i', $file->getFilename())) {
            $haystack[] = (string) file_get_contents($file->getPathname());
        }
    }
}
foreach (glob($root.'/public/*.{json,webmanifest,html,php,js,txt,xml}', GLOB_BRACE) ?: [] as $file) {
    $haystack[] = (string) file_get_contents($file);
}
$haystack = implode("\n", $haystack);

$removed = 0;
$bytes = 0;
foreach (['storage/app/public', 'storage/app/private', 'public/images'] as $dir) {
    if (! is_dir($root.'/'.$dir)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        $name = $file->getFilename();
        // Folder dibiarkan (unggahan baru menulis ke sana); hanya berkas yang dibuang.
        if ($file->isDir() || str_starts_with($name, '.') || strpos($haystack, $name) !== false) {
            continue;
        }
        $bytes += $file->getSize();
        if (@unlink($file->getPathname())) {
            $removed++;
        }
    }
}

printf("%d berkas tidak terpakai dibuang (%.1f MB).\n", $removed, $bytes / 1048576);
exit(0);
