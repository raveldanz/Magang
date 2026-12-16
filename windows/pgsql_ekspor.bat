@echo off
setlocal EnableExtensions
rem Berkas ini ada di folder windows\; akar proyek satu tingkat di atasnya.
for %%I in ("%~dp0..") do set "SIP_ROOT=%%~fI\"
title SIP-MAGANG - Ekspor data PostgreSQL
cd /d "%SIP_ROOT%"
echo ===============================================================================
echo   EKSPOR DATA POSTGRESQL  (untuk dipindah ke laptop lain)
echo ===============================================================================
call "%SIP_ROOT%scripts\pgsql_common.bat"
if errorlevel 1 goto fail
if not exist "%SIP_ROOT%database\pgsql" mkdir "%SIP_ROOT%database\pgsql"
set "OUT=%SIP_ROOT%database\pgsql\magang.dump"
echo Mengekspor database "%PGDATABASE%" ...
"%PG_BIN%\pg_dump.exe" -Fc --no-owner --no-privileges -f "%OUT%" "%PGDATABASE%"
if errorlevel 1 goto fail
echo.
echo SELESAI: %OUT%
echo Salin berkas itu ke folder yang sama di laptop tujuan, lalu jalankan windows\pgsql_impor.bat di sana.
echo Berkas ini memuat data pengguna: jangan dibagikan ke orang lain.
echo.
pause
exit /b 0
:fail
echo.
echo Ekspor TIDAK berhasil. Baca pesan [GAGAL] di atas.
pause
exit /b 1
