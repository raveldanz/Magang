<#
  Membuat zip demo SIP-MAGANG yang siap dijalankan di laptop Windows lain
  (cukup ekstrak lalu klik dua kali 1_MULAI_DEMO.bat; tidak perlu composer/npm/PostgreSQL).

  Pakai (dari folder proyek):
      powershell -ExecutionPolicy Bypass -File scripts\make_demo_zip.ps1
      powershell -ExecutionPolicy Bypass -File scripts\make_demo_zip.ps1 -NoPhp     # tanpa PHP portabel (zip lebih kecil)
      powershell -ExecutionPolicy Bypass -File scripts\make_demo_zip.ps1 -SkipBuild # jangan jalankan npm run build
      powershell -ExecutionPolicy Bypass -File scripts\make_demo_zip.ps1 -KeepDatabase # salinan lokal berisi data kerja, jangan dibagikan

  Isi zip: kode, vendor/, public/build, .env baru dengan APP_KEY tersendiri, database SQLite berisi data demo yang
  BARU dibuat (migrate:fresh --seed) + salinan awalnya (database.awal.sqlite untuk RESET_DATA_DEMO.bat),
  berkas contoh yang dirujuk data demo, folder php/ (PHP portabel + Visual C++ Runtime), dan
  PANDUAN_IT_SIP-MAGANG.pdf di folder teratas.
  TIDAK disertakan: .git, node_modules, log, sesi, cache, berkas token/agen, tangkapan layar uji,
  cadangan database, unggahan & lampiran chat hasil uji coba lokal.
#>
param(
    [switch]$NoPhp,
    [switch]$SkipBuild,
    [switch]$KeepDatabase,
    [switch]$SkipTests,
    [string]$OutDir
)

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
Set-Location $root
if (-not $OutDir) { $OutDir = Split-Path -Parent $root }

function Fail($msg) { Write-Host "[GAGAL] $msg" -ForegroundColor Red; exit 1 }
function Info($msg) { Write-Host "[INFO]  $msg" }

# --- PHP ------------------------------------------------------------------------------------
$phpCmd = Get-Command php -ErrorAction SilentlyContinue
$phpExe = $null
if ($phpCmd) { $phpExe = $phpCmd.Source }
if (-not $phpExe) {
    $found = Get-ChildItem "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\PHP.PHP.8*\php.exe" -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($found) { $phpExe = $found.FullName }
}
if (-not $phpExe) { Fail 'PHP tidak ditemukan di komputer ini.' }
Info "PHP: $phpExe"

# --- Prasyarat --------------------------------------------------------------------------------
if (-not (Test-Path 'vendor\autoload.php')) { Fail 'vendor/ tidak ada. Jalankan composer install dulu.' }
if (-not (Test-Path '.env.example')) { Fail '.env.example tidak ada.' }
if (Test-Path 'public\hot') {
    Fail 'public\hot ada: Vite dev server (npm run dev) masih berjalan. Tutup dulu jendela Vite, lalu ulangi.'
}

if (-not $SkipBuild) {
    $npm = Get-Command npm -ErrorAction SilentlyContinue
    if ($npm -and (Test-Path 'node_modules')) {
        Info 'Membangun aset (npm run build)...'
        & cmd /c "npm run build" | Out-Null
        if ($LASTEXITCODE -ne 0) { Fail 'npm run build gagal. Jalankan manual untuk melihat pesan errornya.' }
    } else {
        Info 'npm/node_modules tidak tersedia: memakai public/build yang sudah ada.'
    }
}
if (-not (Test-Path 'public\build\manifest.json')) { Fail 'public/build/manifest.json tidak ada. Jalankan npm run build.' }
$manifestTime = (Get-Item 'public\build\manifest.json').LastWriteTime
$newer = Get-ChildItem resources -Recurse -File | Where-Object { $_.LastWriteTime -gt $manifestTime } | Select-Object -First 1
if ($newer) { Write-Host "[PERHATIAN] Ada berkas di resources/ yang lebih baru dari hasil build ($($newer.Name)). Jalankan npm run build agar tampilan tidak basi." -ForegroundColor Yellow }

if ($SkipTests) {
    Write-Host '[PERHATIAN] -SkipTests: pengujian otomatis dilewati (hanya untuk menguji skrip ini, jangan untuk zip yang diserahkan).' -ForegroundColor Yellow
} else {
    Info 'Menjalankan pengujian otomatis (php artisan test)...'
    $savedConfigCache = $env:APP_CONFIG_CACHE
    try {
        $env:APP_CONFIG_CACHE = Join-Path ([IO.Path]::GetTempPath()) "sip-magang-test-$([guid]::NewGuid()).php"
        & $phpExe artisan test --compact 2>&1 | Select-Object -Last 3 | ForEach-Object { Write-Host "        $_" }
        $testExitCode = $LASTEXITCODE
    } finally {
        $env:APP_CONFIG_CACHE = $savedConfigCache
    }
    if ($testExitCode -ne 0) { Fail 'Ada pengujian yang gagal. Perbaiki dulu sebelum membuat zip demo.' }
}

# --- Susun folder sementara -------------------------------------------------------------------
$stamp = Get-Date -Format 'yyyyMMdd-HHmm'
$name = "SIP-MAGANG-demo-$stamp"
$stage = Join-Path ([System.IO.Path]::GetTempPath()) "$name-$([guid]::NewGuid().ToString('N').Substring(0, 8))"
$dest = Join-Path $stage 'SIP-MAGANG'
New-Item -ItemType Directory -Path $dest -Force | Out-Null

Info 'Menyalin berkas proyek...'
$excludeDirs = @(
    '.git', 'node_modules', '.idea', '.vscode',
    (Join-Path $root 'php'),
    (Join-Path $root 'public\test-artifacts'), (Join-Path $root 'public\storage'), (Join-Path $root 'public\presentation'),
    (Join-Path $root 'storage\logs'), (Join-Path $root 'storage\app\backups'), (Join-Path $root 'storage\app\private\backups'),
    # Penanda sinkron sekolah milik database laptop ini; database zip baru harus sinkron sendiri (lihat routes/console.php)
    (Join-Path $root 'storage\app\private\sync'),
    (Join-Path $root 'database\cadangan'), (Join-Path $root 'database\pgsql'),
    (Join-Path $root 'storage\framework\sessions'), (Join-Path $root 'storage\framework\views'),
    (Join-Path $root 'storage\framework\cache'), (Join-Path $root 'storage\framework\testing'),
    (Join-Path $root 'bootstrap\cache'), (Join-Path $root 'scripts\archive')
)
$excludeFiles = @(
    '.env*', '*.history.md', '*.history', '*.key',
    '.phpunit.result.cache', '*.pptx', '*.docx', '*.log', '*.tmp', 'hot', 'auth.json', 'demo_server.txt',
    'db_magang', '.gh-token.txt', '*.bundle', '*.tgz', '*.dump', 'ALAMAT_DEMO.html', '__*_tmp.js',
    'database.sqlite-wal', 'database.sqlite-shm', 'database.awal.sqlite'
)
if (-not $KeepDatabase) {
    # Seeder membuat ulang contoh. Menyalin storage kerja dapat membawa dokumen pribadi yang
    # kebetulan memakai nama sama dengan fixture, meski nama itu lolos pemeriksaan referensi.
    $excludeDirs += (Join-Path $root 'storage\app')
    $excludeFiles += 'database.sqlite'
}
# Gagal-tertutup: semua folder tersembunyi di folder teratas (nama berawalan titik) tidak disalin,
# dan berkas tersembunyi di folder teratas dihapus dari salinan kecuali $keepHidden (lihat bawah).
Get-ChildItem $root -Directory -Force | Where-Object { $_.Name.StartsWith('.') } | ForEach-Object { $excludeDirs += $_.FullName }

# Tambahan: berkas lokal pengembang yang didaftarkan di .git/info/exclude (catatan, skrip coba-coba)
# juga tidak ikut. Pola berwildcard lewat /XD dan /XF; nama biasa lewat /XD dan dihapus dari salinan.
$localOnly = @()
$localExclude = (& git -C $root rev-parse --git-path info/exclude 2>$null)
if ($localExclude -and -not [System.IO.Path]::IsPathRooted($localExclude)) { $localExclude = Join-Path $root $localExclude }
if (-not $localExclude -or -not (Test-Path $localExclude)) {
    Write-Host '[PERHATIAN] .git/info/exclude tidak ditemukan; hanya daftar bawaan yang dikecualikan.' -ForegroundColor Yellow
} else {
    foreach ($line in Get-Content $localExclude) {
        $pattern = $line.Trim()
        if (-not $pattern -or $pattern.StartsWith('#')) { continue }
        $pattern = $pattern.Trim('/')
        if ($pattern -match '[*?]') { $leaf = ($pattern -replace '^.*/', ''); $excludeFiles += $leaf; $excludeDirs += $leaf }
        else { $localOnly += $pattern; $excludeDirs += (Join-Path $root ($pattern -replace '/', '\')) }
    }
}

& robocopy $root $dest /E /XJ /R:1 /W:1 /NFL /NDL /NJH /NJS /NP /XD @excludeDirs /XF @excludeFiles | Out-Null
if ($LASTEXITCODE -ge 8) { Fail "robocopy gagal (kode $LASTEXITCODE)." }

# Folder teratas zip hanya berisi yang dipakai di laptop tujuan, agar petugas IT tidak bingung.
# (Dihapus dari salinan, bukan lewat /XF robocopy, supaya berkas bernama sama di vendor/ tidak ikut hilang.)
$devOnly = @(
    '.github', 'tests', '.editorconfig', '.npmrc',
    'windows\start_dev.bat', 'windows\start_demo_kantor.bat', 'windows\pgsql_ekspor.bat', 'windows\pgsql_impor.bat',
    # Pemasangan server lewat Composer/npm (package.json tidak ikut zip): tidak berfungsi di paket ini.
    'windows\PASANG.bat', 'windows\PERBARUI.bat', 'README.md', 'docs\Panduan_IT_Demo_SIP-MAGANG.pdf',
    'package.json', 'package-lock.json', 'vite.config.js', 'tailwind.config.js', 'postcss.config.js', 'phpunit.xml', 'phpunit.pgsql.xml'
)
foreach ($item in $devOnly + $localOnly) {
    $p = Join-Path $dest $item
    if (Test-Path $p) { Remove-Item $p -Recurse -Force }
}
Get-ChildItem -LiteralPath $dest -Force | Where-Object { $_.Name.StartsWith('.') } |
    Remove-Item -Recurse -Force

foreach ($d in 'storage\logs', 'storage\framework\sessions', 'storage\framework\views', 'storage\framework\cache\data', 'bootstrap\cache', 'storage\app\public', 'storage\app\private') {
    New-Item -ItemType Directory -Path (Join-Path $dest $d) -Force | Out-Null
}
Set-Content -Path (Join-Path $dest 'bootstrap\cache\.gitignore') -Value "*`n!.gitignore" -Encoding ascii

# Buat konfigurasi dari templat repositori. Jangan pernah membawa .env kerja, termasuk
# kata sandi, URL layanan, APP_PREVIOUS_KEYS dan kredensial yang tidak dikenal skrip.
$envPath = Join-Path $dest '.env'
$templatePath = Join-Path $root '.env.example'
Copy-Item -LiteralPath $templatePath -Destination (Join-Path $dest '.env.example')
$envText = [System.IO.File]::ReadAllText($templatePath)
$keyBytes = New-Object byte[] 32
$random = [System.Security.Cryptography.RandomNumberGenerator]::Create()
try { $random.GetBytes($keyBytes) } finally { $random.Dispose() }
$demoSettings = [ordered]@{
    APP_ENV = 'local'
    APP_KEY = 'base64:' + [Convert]::ToBase64String($keyBytes)
    APP_DEBUG = 'false'
    LOG_STACK = 'daily'
    LOG_LEVEL = 'warning'
    DB_CONNECTION = 'sqlite'
}
foreach ($setting in $demoSettings.GetEnumerator()) {
    $pattern = '(?m)^' + [regex]::Escape($setting.Key) + '=[^\r\n]*'
    $envText = [regex]::Replace($envText, $pattern, '')
    $envText = $envText.TrimEnd() + [Environment]::NewLine + "$($setting.Key)=$($setting.Value)" + [Environment]::NewLine
}
[System.IO.File]::WriteAllText($envPath, $envText, (New-Object System.Text.UTF8Encoding($false)))

# --- Database demo -----------------------------------------------------------------------------
# Bawaan: database demo dibuat BARU dari seeder di folder salinan, sehingga zip tidak membawa akun/data
# hasil uji coba lokal. -KeepDatabase memakai database.sqlite folder kerja (disalin konsisten lewat VACUUM INTO).
$destDb = Join-Path $dest 'database\database.sqlite'
$sqliteCopy = {
    param([string]$from, [string]$to)
    if (Test-Path $to) { Remove-Item $to -Force }
    $code = "`$pdo = new PDO('sqlite:' . `$argv[1]); `$pdo->exec('PRAGMA wal_checkpoint(TRUNCATE)'); `$pdo->exec('VACUUM INTO ' . `$pdo->quote(`$argv[2]));"
    & $phpExe -r $code $from $to
    if ($LASTEXITCODE -ne 0 -or -not (Test-Path $to)) { Fail "Gagal menyalin database SQLite ke $to." }
}
if ($KeepDatabase) {
    $srcDb = Join-Path $root 'database\database.sqlite'
    if (-not (Test-Path $srcDb)) { Fail 'database\database.sqlite tidak ada di folder kerja.' }
    Write-Host '[PERHATIAN] -KeepDatabase menyertakan data kerja. Gunakan ZIP ini hanya untuk pemindahan lokal internal.' -ForegroundColor Yellow
    Info 'Menyalin database.sqlite folder kerja (-KeepDatabase)...'
    & $sqliteCopy $srcDb $destDb
} else {
    Info 'Membuat database demo baru dari seeder (migrate:fresh --seed, bisa 1-3 menit)...'
    # Variabel proses mendahului .env di Laravel. Pastikan seeder hanya membuka SQLite salinan,
    # dan gunakan kunci paket sekalipun terminal pembuat sedang memuat variabel proyek lain.
    $savedEnv = @{}
    $isolatedVars = @(
        Get-ChildItem Env: | Where-Object Name -match '^(APP_|DB_|PG|MAIL_|AWS_|VAPID_|DEMO_|CACHE_|SESSION_|QUEUE_|FILESYSTEM_|VIEW_|COMPOSER_AUTH$)' |
            Select-Object -ExpandProperty Name
    )
    foreach ($v in $isolatedVars) {
        $savedEnv[$v] = [Environment]::GetEnvironmentVariable($v, 'Process')
        [Environment]::SetEnvironmentVariable($v, $null, 'Process')
    }
    $seedLog = Join-Path $stage 'seed.log'
    $seedErr = Join-Path $stage 'seed.err'
    try {
        New-Item -ItemType File -Path $destDb | Out-Null
        # Pisahkan stderr supaya shell tidak menghentikan proses saat seeder mencetak peringatan.
        $proc = Start-Process -FilePath $phpExe -ArgumentList @("`"$(Join-Path $dest 'artisan')`"", 'migrate:fresh', '--seed', '--force', '--no-interaction') `
            -WorkingDirectory $dest -WindowStyle Hidden -Wait -PassThru -RedirectStandardOutput $seedLog -RedirectStandardError $seedErr
        $seedCode = $proc.ExitCode
        Get-Content $seedLog, $seedErr -ErrorAction SilentlyContinue | Where-Object { $_.Trim() } | Select-Object -Last 3 | ForEach-Object { Write-Host "        $_" }
    } finally {
        Remove-Item -LiteralPath $seedLog, $seedErr -ErrorAction SilentlyContinue
        foreach ($v in $savedEnv.Keys) { [Environment]::SetEnvironmentVariable($v, $savedEnv[$v], 'Process') }
    }
    if ($seedCode -ne 0) { Fail 'migrate:fresh --seed gagal di folder salinan. Jalankan manual untuk melihat pesannya.' }

    Info 'Database demo baru siap; data dan unggahan folder kerja tidak ikut ke ZIP.'
}
Get-ChildItem (Join-Path $dest 'database') -Filter 'database.sqlite-*' | Remove-Item -Force
# Buang unggahan/gambar yang tidak dirujuk database demo maupun kode (tangkapan layar uji,
# logo uji unggah, tanda tangan) sebelum salinan awal dibuat.
Info 'Membuang berkas yang tidak terpakai...'
& $phpExe (Join-Path $dest 'scripts\demo_prune_storage.php') $dest | ForEach-Object { Write-Host "        $_" }
if ($LASTEXITCODE -ne 0) { Fail 'Gagal membuang berkas yang tidak terpakai.' }
# Salinan awal untuk RESET_DATA_DEMO.bat (mengembalikan data setelah gladi bersih)
& $sqliteCopy $destDb (Join-Path $dest 'database\database.awal.sqlite')

# Pustaka khusus pengembang (pengujian, faker, pemformat kode) tidak dipakai di laptop tujuan.
$composerPhar = Join-Path (Split-Path -Parent $phpExe) 'composer.phar'
if (-not (Test-Path $composerPhar)) {
    $composerCmd = Get-Command composer -ErrorAction SilentlyContinue
    if ($composerCmd) { $composerPhar = Join-Path (Split-Path -Parent $composerCmd.Source) 'composer.phar' }
}
if (Test-Path $composerPhar) {
    Info 'Membuang pustaka khusus pengembang (composer install --no-dev)...'
    $cLog = Join-Path $stage 'composer.log'
    $cErr = Join-Path $stage 'composer.err'
    $proc = Start-Process -FilePath $phpExe -ArgumentList @("`"$composerPhar`"", 'install', '--no-dev', '--optimize-autoloader', '--no-interaction', '--no-progress') `
        -WorkingDirectory $dest -NoNewWindow -Wait -PassThru -RedirectStandardOutput $cLog -RedirectStandardError $cErr
    $cCode = $proc.ExitCode
    if ($cCode -ne 0) {
        Get-Content $cLog, $cErr -ErrorAction SilentlyContinue | Where-Object { $_.Trim() } | Select-Object -Last 5 | ForEach-Object { Write-Host "        $_" }
        Remove-Item $cLog, $cErr -ErrorAction SilentlyContinue
        Fail 'composer install --no-dev gagal di folder salinan.'
    }
    Remove-Item $cLog, $cErr -ErrorAction SilentlyContinue
    Get-ChildItem (Join-Path $dest 'bootstrap\cache') -Filter '*.php' -ErrorAction SilentlyContinue | Remove-Item -Force
} else {
    Write-Host '[PERHATIAN] composer.phar tidak ditemukan: pustaka khusus pengembang ikut ke zip.' -ForegroundColor Yellow
}

$handover = Join-Path $root 'docs\SERAH-TERIMA.md'
if (Test-Path $handover) { Copy-Item $handover (Join-Path $dest 'PANDUAN_SERAH_TERIMA.md') -Force }

$guidePdf = Join-Path $root 'docs\Panduan_IT_Demo_SIP-MAGANG.pdf'
if (Test-Path $guidePdf) {
    Copy-Item $guidePdf (Join-Path $dest 'PANDUAN_IT_SIP-MAGANG.pdf') -Force
} else {
    Write-Host '[PERHATIAN] docs\Panduan_IT_Demo_SIP-MAGANG.pdf belum ada (php scripts\build_it_guide.php).' -ForegroundColor Yellow
}

if (-not $NoPhp) {
    Info 'Menyertakan PHP portabel...'
    & robocopy (Split-Path -Parent $phpExe) (Join-Path $dest 'php') /E /R:1 /W:1 /NFL /NDL /NJH /NJS /NP /XD dev extras /XF *.db *.pdb php8phpdbg.dll phpdbg.exe php-cgi.exe php-win.exe | Out-Null
    if ($LASTEXITCODE -ge 8) { Fail 'Gagal menyalin PHP.' }
    if (-not (Test-Path (Join-Path $dest 'php\php.ini'))) { Fail 'php.ini tidak ditemukan di folder PHP: ekstensi tidak akan aktif di laptop tujuan.' }

    # PHP untuk Windows butuh Microsoft Visual C++ Runtime. Laptop baru/kantor sering belum punya,
    # sehingga php.exe gagal dibuka. Microsoft mengizinkan DLL runtime ini disertakan di samping aplikasi
    # (app-local), dan Windows mencarinya di folder php.exe lebih dulu.
    $vcDlls = 'vcruntime140.dll', 'vcruntime140_1.dll', 'msvcp140.dll'
    $vcCopied = 0
    foreach ($dll in $vcDlls) {
        $src = Join-Path $env:SystemRoot "System32\$dll"
        if (Test-Path $src) {
            Copy-Item $src (Join-Path $dest "php\$dll") -Force
            $vcCopied++
        }
    }
    if ($vcCopied -lt 2) {
        Write-Host '[PERHATIAN] Visual C++ Runtime tidak ditemukan di laptop ini, jadi tidak ikut ke zip. Bawa VC_redist.x64.exe untuk laptop tujuan.' -ForegroundColor Yellow
    } else {
        Info "Visual C++ Runtime disertakan ($vcCopied berkas) agar PHP jalan tanpa instalasi tambahan."
    }
}

# --- Uji folder hasil salinan (bukan folder kerja) ---------------------------------------------
Info 'Memeriksa hasil salinan...'
$testPhp = $phpExe
if (-not $NoPhp) { $testPhp = Join-Path $dest 'php\php.exe' }
& $testPhp (Join-Path $dest 'scripts\demo_preflight.php') --check
if ($LASTEXITCODE -ne 0) { Fail 'Hasil salinan tidak lolos pemeriksaan.' }

# --- Zip ---------------------------------------------------------------------------------------
$zip = Join-Path $OutDir "$name.zip"
if (Test-Path $zip) { Remove-Item $zip -Force }
Info 'Memampatkan (bisa 1-2 menit)...'
Push-Location $stage
# Jalur lengkap: bila skrip dipanggil dari Git Bash, "tar.exe" jatuh ke GNU tar yang tidak bisa membuat zip
# dan menganggap "C:\..." sebagai alamat host.
$tarExe = Join-Path $env:SystemRoot 'System32\tar.exe'
if (-not (Test-Path $tarExe)) { $tarExe = 'tar.exe' }
& $tarExe -a -c -f $zip 'SIP-MAGANG'
$tarCode = $LASTEXITCODE
Pop-Location
if ($tarCode -ne 0 -or -not (Test-Path $zip)) { Fail 'Gagal membuat zip.' }
Remove-Item $stage -Recurse -Force

$sizeMb = [math]::Round((Get-Item $zip).Length / 1MB, 1)
Write-Host ''
Write-Host "SELESAI: $zip ($sizeMb MB)" -ForegroundColor Green
Write-Host 'Di laptop tujuan: ekstrak zip ke C:\, buka folder SIP-MAGANG, klik dua kali 1_MULAI_DEMO.bat.'
Write-Host 'Panduan untuk petugas IT: PANDUAN_IT_SIP-MAGANG.pdf dan BACA_DULU.txt di dalam zip.'
