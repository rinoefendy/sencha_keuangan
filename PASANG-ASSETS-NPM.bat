@echo off
chcp 65001 >nul
cd /d "%~dp0"

echo.
echo ========================================
echo   Pasang ulang aset npm - Sencha
echo ========================================
echo.
echo Menjalankan npm install, lalu npm run build ...
echo ^(build = siap dipakai tanpa perlu npm run dev^)
echo ========================================
echo.

where npm >nul 2>&1
if %ERRORLEVEL% neq 0 (
  echo ERROR: npm tidak ditemukan. Pasang Node.js LTS dari https://nodejs.org
  pause
  exit /b 1
)

call npm install
if %ERRORLEVEL% neq 0 (
  echo.
  echo npm install gagal. Coba tutup Cursor/terminal lain yang memakai folder ini, lalu jalankan lagi file ini.
  pause
  exit /b 1
)

echo.
echo Menghapus public\hot jika ada ^(agar tidak mencari Vite yang tidak jalan^)...
if exist "public\hot" del /f /q "public\hot"

echo Membangun aset untuk browser ^(npm run build^)...
call npm run build
if %ERRORLEVEL% neq 0 (
  echo npm run build gagal. Lihat pesan error di atas.
  pause
  exit /b 1
)

echo.
echo Selesai. Di browser tekan Ctrl+F5 pada halaman login.
pause
