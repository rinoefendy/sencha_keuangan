@echo off
chcp 65001 >nul
cd /d "%~dp0"

if exist "public\hot" (
  del /f /q "public\hot"
)

echo.
echo ========================================
echo   Sencha Keuangan — mode sederhana
echo ========================================
echo.
echo 1) Pastikan XAMPP: MySQL sudah hijau - tombol Start.
echo 2) Jangan tutup jendela ini saat pakai aplikasi.
echo 3) Buka browser, ketik: http://127.0.0.1:8000 — Anda akan diarahkan ke halaman Masuk.
echo ========================================
echo.

where php >nul 2>&1
if %ERRORLEVEL%==0 (
  php artisan serve
) else (
  if exist "C:\xampp\php\php.exe" (
    "C:\xampp\php\php.exe" artisan serve
  ) else (
    echo ERROR: PHP tidak ditemukan. Pasang XAMPP atau tambahkan php ke PATH.
    pause
    exit /b 1
  )
)

pause
