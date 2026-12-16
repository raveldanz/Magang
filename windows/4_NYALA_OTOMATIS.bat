@echo off
setlocal EnableExtensions
rem Berkas ini ada di folder windows\; akar proyek satu tingkat di atasnya.
for %%I in ("%~dp0..") do set "SIP_ROOT=%%~fI\"
title SIP-MAGANG - Nyala Otomatis Saat Windows Dibuka
cd /d "%SIP_ROOT%"
echo ====================================================
echo    SIP-MAGANG - NYALA OTOMATIS SAAT WINDOWS DIBUKA
echo ====================================================
echo  Bila aktif, 1_MULAI_DEMO.bat berjalan sendiri setiap kali akun Windows ini
echo  dibuka (setelah komputer dinyalakan, restart, atau listrik padam).
echo  Jalankan berkas ini sekali lagi untuk mematikannya.
echo.

rem SIPMAGANG_STARTUP_DIR hanya untuk pengujian; bawaannya folder Startup milik pengguna ini.
set "STARTUP_DIR=%SIPMAGANG_STARTUP_DIR%"
if not defined STARTUP_DIR for /f "delims=" %%D in ('powershell -NoProfile -Command "[Environment]::GetFolderPath('Startup')"') do set "STARTUP_DIR=%%D"
set "LINK=%STARTUP_DIR%\SIP-MAGANG.lnk"

if exist "%LINK%" (
    del /f /q "%LINK%"
    if exist "%LINK%" (
        echo [GAGAL] Pintasan tidak bisa dihapus: %LINK%
        goto end
    )
    echo [OK] Nyala otomatis DIMATIKAN. SIP-MAGANG tidak lagi berjalan sendiri saat Windows dibuka.
    goto end
)

set "SIP_LINK=%LINK%"
set "SIP_TARGET=%SIP_ROOT%1_MULAI_DEMO.bat"
set "SIP_DIR=%SIP_ROOT%"
powershell -NoProfile -ExecutionPolicy Bypass -Command "$s = (New-Object -ComObject WScript.Shell).CreateShortcut($env:SIP_LINK); $s.TargetPath = $env:SIP_TARGET; $s.WorkingDirectory = $env:SIP_DIR; $s.WindowStyle = 7; $s.Description = 'Menyalakan SIP-MAGANG'; $s.Save()"
if not exist "%LINK%" (
    echo [GAGAL] Pintasan tidak berhasil dibuat di %STARTUP_DIR%
    goto end
)
echo [OK] Nyala otomatis AKTIF. Pintasan dibuat di:
echo      %LINK%
echo.
echo  Supaya benar-benar berjalan tanpa ditunggui:
echo   - Atur Windows agar langsung masuk ke akun ini tanpa password, atau pastikan
echo     ada petugas yang membuka akun Windows setelah komputer menyala.
echo   - Atur BIOS "Restore on AC Power Loss" = On bila komputer harus menyala
echo     sendiri setelah listrik padam (lihat buku petunjuk komputer).

:end
echo.
if not defined SIPMAGANG_STARTUP_DIR pause
endlocal
