@echo off
title Auto Capture 24 Kamera CCTV PTBA
color 0b

echo =================================================================
echo   PTBA AUTO-CAPTURE CCTV TO LAPORAN PREVENTIVE MAINTENANCE
echo =================================================================
echo.

cd /d "%~dp0"

echo [1/2] Memeriksa Laravel Server...
powershell -Command "try { $r = Invoke-WebRequest -Uri 'http://127.0.0.1:8000/cctv' -TimeoutSec 2 -UseBasicParsing; Write-Host 'Laravel Server AKTIF.' -ForegroundColor Green } catch { Write-Host 'Menyalakan Laravel Server...' -ForegroundColor Yellow; Start-Process -FilePath 'D:\xampp\php\php.exe' -ArgumentList 'artisan serve --host=127.0.0.1 --port=8000' -WindowStyle Hidden; Start-Sleep -Seconds 2 }"

echo.
echo [2/2] Menjalankan Bot Auto-Capture (Python Selenium)...
"C:\Users\ravi\AppData\Local\Programs\Python\Python313\python.exe" auto_capture_ptba.py

pause

