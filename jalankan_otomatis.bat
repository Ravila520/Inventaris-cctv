@echo off
title CCTV Monitoring PTBA - Server Launcher Otomatis
color 0A

echo ========================================================
echo   MONITORING CCTV PT BUKIT ASAM TBK (LARAVEL)
echo   Script Eksekusi & Server Otomatis
echo ========================================================
echo.

:: Cari lokasi php.exe secara otomatis
set PHP_CMD=php
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    if exist "D:\xampp\php\php.exe" (
        set PHP_CMD="D:\xampp\php\php.exe"
    ) else if exist "C:\xampp\php\php.exe" (
        set PHP_CMD="C:\xampp\php\php.exe"
    ) else if exist "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" (
        set PHP_CMD="C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"
    ) else if exist "C:\laragon\bin\php\php-8.2.0-Win32-vs16-x64\php.exe" (
        set PHP_CMD="C:\laragon\bin\php\php-8.2.0-Win32-vs16-x64\php.exe"
    ) else if exist "C:\php\php.exe" (
        set PHP_CMD="C:\php\php.exe"
    ) else (
        echo [ERROR] executable 'php' tidak ditemukan di PATH, XAMPP, atau Laragon.
        echo Silakan pastikan XAMPP / Laragon / PHP sudah terinstall.
        pause
        exit /b 1
    )
)

echo [1/3] Menyiapkan Database MySQL CCTV...
%PHP_CMD% artisan migrate --force

echo.
echo [2/3] Membuka Browser Aplikasi...
start http://localhost:8000/cctv

echo.
echo [3/3] Menjalankan Laravel Development Server di http://localhost:8000 ...
echo Tekan Ctrl+C untuk menghentikan server.
echo.
%PHP_CMD% artisan serve --port=8000

pause
