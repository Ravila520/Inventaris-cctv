@echo off
title CCTV Ops - PTBA IT Operations Server
echo ========================================================
echo   Memulai CCTV Network Asset System (PT Bukit Asam)
echo ========================================================
echo.

:: 1. Periksa & jalankan MySQL XAMPP jika belum aktif
echo [1/3] Memeriksa database MySQL di port 3306...
netstat -ano | findstr :3306 >nul
if %errorlevel% neq 0 (
    echo       MySQL belum aktif. Menyalakan MySQL XAMPP...
    start "" /B "D:\xampp\mysql\bin\mysqld.exe" --defaults-file="D:\xampp\mysql\bin\my.ini" --standalone
    timeout /t 3 /nobreak >nul
) else (
    echo       MySQL sudah aktif dan siap.
)

:: 2. Buka browser otomatis ke aplikasi
echo [2/3] Membuka browser ke http://127.0.0.1:8000...
start http://127.0.0.1:8000

:: 3. Jalankan server Laravel
echo [3/3] Menjalankan Web Server di http://127.0.0.1:8000...
echo.
echo ========================================================
echo   Aplikasi AKTIF! 
echo   JANGAN TUTUP jendela ini selama Anda menggunakan web.
echo   Tekan Ctrl + C untuk menghentikan server saat selesai.
echo ========================================================
echo.

cd /d "%~dp0"
"D:\xampp\php\php.exe" -S 127.0.0.1:8000 server.php
