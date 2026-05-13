@echo off
chcp 65001 >nul
cd /d "%~dp0"

echo.
echo ========================================
echo   Buat / perbarui akun Superadmin
echo ========================================
echo.
echo Langkah ini AMAN dijalankan berulang kali.
echo Pastikan XAMPP MySQL sudah HIJAU - tombol Start.
echo ========================================
echo.

if exist "C:\xampp\php\php.exe" (
  set "PHP_EXE=C:\xampp\php\php.exe"
) else (
  set "PHP_EXE=php"
)

echo [1/2] Memperbarui tabel database...
"%PHP_EXE%" artisan migrate --force
if errorlevel 1 (
  echo.
  echo GAGAL migrate. Cek MySQL XAMPP sudah jalan.
  pause
  exit /b 1
)

echo.
echo [2/2] Menanam akun superadmin...
"%PHP_EXE%" artisan db:seed --force
if errorlevel 1 (
  echo.
  echo GAGAL seed. Lihat pesan error di atas.
  pause
  exit /b 1
)

echo.
echo ========================================
echo   SELESAI - cara login
echo ========================================
echo.
echo 1^) Jalankan file JALANKAN-APLIKASI.bat - biarkan jendela terbuka
echo 2^) Buka browser: http://127.0.0.1:8000
echo 3^) Login dengan:
echo.
echo    Email      : admin@sencha.local
echo    Kata sandi : SenchaSuper2026!
echo.
echo    Jika sandi sudah diubah di file .env, pakai sandi itu.
echo.
echo Ganti sandi: buka file .env dengan Notepad, ubah baris
echo SENCHA_SUPERADMIN_PASSWORD lalu jalankan file BAT ini lagi.
echo ========================================
echo.
pause
