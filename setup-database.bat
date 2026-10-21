@echo off
title BOWO - Setup Database MySQL XAMPP
color 0A
echo.
echo  ============================================
echo   BOWO - Inisialisasi Database MySQL (XAMPP)
echo  ============================================
echo.

cd /d "%~dp0"

echo  [1/4] Mengecek PHP XAMPP...
if exist "C:\xampp\php\php.exe" (
    set PHP=C:\xampp\php\php.exe
) else (
    where php >nul 2>&1
    if errorlevel 1 (
        echo  [ERROR] PHP tidak ditemukan! Pastikan XAMPP terinstall di C:\xampp\
        pause
        exit /b 1
    )
    set PHP=php
)
echo        PHP terdeteksi: %PHP%


if not exist "vendor\autoload.php" (
    echo.
    echo  Mengecek Composer untuk install vendor...
    where composer >nul 2>&1
    if not errorlevel 1 (
        composer install --no-interaction
    )
)

echo.
echo  [2/4] Menyiapkan database bowo_db di MySQL...
if exist "C:\xampp\mysql\bin\mysql.exe" (
    "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS bowo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    if errorlevel 1 (
        echo  [WARNING] Tidak dapat membuat database melalui mysql.exe. Pastikan MySQL di XAMPP sudah AKTIF (Start).
    ) else (
        echo        Database bowo_db siap.
    )
) else (
    echo        Melewati pembuatan via mysql.exe (akan dibuat otomatis jika MySQL aktif).
)

echo.
echo  [3/4] Menjalankan migrasi tabel MySQL...
%PHP% artisan migrate:fresh --force
if errorlevel 1 (
    echo.
    echo  [ERROR] Migrasi gagal!
    echo  Pastikan modul MySQL di XAMPP Control Panel sudah dalam keadaan AKTIF (Start).
    pause
    exit /b 1
)

echo.
echo  [4/4] Mengisi data awal (seeder)...
%PHP% artisan db:seed --force
if errorlevel 1 (
    echo.
    echo  [ERROR] Seeder gagal!
    pause
    exit /b 1
)

echo.
echo  ============================================
echo   SELESAI! Database MySQL berhasil dibuat.
echo  ============================================
echo.
echo  Akses aplikasi melalui Apache XAMPP:
echo    http://localhost/BOWO_Laravel
echo.
pause
