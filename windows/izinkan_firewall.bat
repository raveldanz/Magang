@echo off
setlocal EnableExtensions
rem Berkas ini ada di folder windows\; akar proyek satu tingkat di atasnya.
for %%I in ("%~dp0..") do set "SIP_ROOT=%%~fI\"
title SIP-MAGANG - Izin Windows Firewall
cd /d "%SIP_ROOT%"

rem Mengizinkan perangkat lain di WiFi membuka server demo (php.exe).
rem HARUS dijalankan sebagai Administrator: klik kanan berkas ini > Run as administrator.

net session >nul 2>&1
if errorlevel 1 (
    echo [GAGAL] Berkas ini harus dijalankan sebagai Administrator.
    echo         Klik kanan windows\izinkan_firewall.bat ^> Run as administrator.
    echo.
    if /i not "%~1"=="/auto" pause
    exit /b 1
)

set "PHP_EXE="
if exist "%SIP_ROOT%php\php.exe" set "PHP_EXE=%SIP_ROOT%php\php.exe"
if defined PHP_EXE goto php_ok
for /f "delims=" %%P in ('where php 2^>nul') do if not defined PHP_EXE set "PHP_EXE=%%P"
if defined PHP_EXE goto php_ok
for /d %%D in ("%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8*") do if exist "%%D\php.exe" set "PHP_EXE=%%D\php.exe"
if defined PHP_EXE goto php_ok
if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
if defined PHP_EXE goto php_ok
echo [GAGAL] PHP tidak ditemukan.
pause
exit /b 1

:php_ok
echo PHP: %PHP_EXE%
echo.
echo Yang akan dilakukan:
echo   1. Menghapus aturan firewall "Block" untuk php.exe di atas (bila ada)
echo   2. Menambah aturan "SIP-MAGANG Demo (PHP)" yang mengizinkan koneksi masuk TCP ke php.exe
echo.
rem /auto: dipanggil 1_MULAI_DEMO.bat (sudah diminta izin lewat jendela UAC), tanpa pertanyaan & jeda
if /i "%~1"=="/auto" goto apply
choice /c YT /m "Lanjutkan"
if errorlevel 2 exit /b 0
:apply

set "SIPMAGANG_PHP=%PHP_EXE%"
powershell -NoProfile -ExecutionPolicy Bypass -Command "$p = $env:SIPMAGANG_PHP; Get-NetFirewallApplicationFilter -Program $p -ErrorAction SilentlyContinue | Get-NetFirewallRule | Where-Object { $_.Direction -eq 'Inbound' -and $_.Action -eq 'Block' } | Remove-NetFirewallRule; Get-NetFirewallRule -DisplayName 'SIP-MAGANG Demo (PHP)' -ErrorAction SilentlyContinue | Remove-NetFirewallRule; New-NetFirewallRule -DisplayName 'SIP-MAGANG Demo (PHP)' -Direction Inbound -Action Allow -Protocol TCP -Program $p -Profile Any | Out-Null; 'Selesai. Aturan firewall untuk php.exe sudah diizinkan.'"
echo.
echo Untuk mencabut izin setelah demo:
echo   netsh advfirewall firewall delete rule name="SIP-MAGANG Demo (PHP)"
echo.
if /i "%~1"=="/auto" (
    timeout /t 3 /nobreak >nul
    endlocal
    exit /b 0
)
pause
endlocal
