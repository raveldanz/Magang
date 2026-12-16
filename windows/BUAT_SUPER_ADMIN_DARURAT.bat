@echo off
setlocal EnableExtensions
rem Berkas ini ada di folder windows\; akar proyek satu tingkat di atasnya.
for %%I in ("%~dp0..") do set "SIP_ROOT=%%~fI\"
title SIP-MAGANG - Buat Super Admin Darurat
cd /d "%SIP_ROOT%"
echo ====================================================
echo    SIP-MAGANG - BUAT SUPER ADMIN DARURAT
echo ====================================================
echo  Pakai bila tidak ada lagi Super Admin yang bisa masuk (lupa password,
echo  akun terkunci, atau pegawai pindah tugas). Berkas ini membuat akun Super
echo  Admin BARU dengan password sementara yang tampil sekali di layar ini.
echo  Akun lama tidak diubah. Setelah masuk, atur ulang password akun lama
echo  lewat menu Pengguna, lalu hapus atau nonaktifkan akun darurat bila tidak dipakai.
echo.

call "%SIP_ROOT%scripts\find_php.bat"
if not defined PHP_EXE (
    echo [GAGAL] PHP tidak ditemukan. Pastikan folder php\ ikut terekstrak utuh.
    goto end
)

set "SA_EMAIL=%~1"
if defined SA_EMAIL goto have_email
set /p "SA_EMAIL= Email untuk akun Super Admin baru (belum pernah dipakai): "
:have_email
if not defined SA_EMAIL (
    echo  Dibatalkan.
    goto end
)
set "SA_NAME=%~2"
if defined SA_NAME goto have_name
set /p "SA_NAME= Nama tampilan (Enter untuk 'Super Admin'): "
:have_name
if not defined SA_NAME set "SA_NAME=Super Admin"

echo.
"%PHP_EXE%" "%SIP_ROOT%artisan" app:create-super-admin "%SA_EMAIL%" --name="%SA_NAME%"
if errorlevel 1 (
    echo.
    echo [GAGAL] Akun tidak dibuat. Baca pesan di atas ^(misalnya email sudah terdaftar^).
    goto end
)
echo.
echo  Catat password sementara di atas, lalu masuk lewat halaman login.
echo  Password wajib diganti setelah masuk pertama kali.

:end
echo.
if "%~1"=="" pause
endlocal
