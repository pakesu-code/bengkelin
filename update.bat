@echo off
title Update Lokal dari GitHub

echo.
echo ============================================
echo   UPDATE: GitHub ke Lokal (nungki246/bengkel)
echo ============================================
echo.

cd /d "C:\www\bengkel"

echo [INFO] Status perubahan lokal saat ini:
echo.
git status --short
echo.

set /p CONFIRM=Lanjutkan pull dari GitHub? Perubahan lokal yang belum di-commit bisa tertimpa! (Y/N): 
if /i "%CONFIRM%" NEQ "Y" (
    echo Dibatalkan.
    pause
    exit /b 0
)

echo.
echo [1/6] Mengambil data terbaru dari GitHub...
git fetch origin
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal fetch! Cek koneksi internet.
    pause
    exit /b 1
)

echo.
echo [2/6] Pull update dari branch main...
git pull origin main
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Pull gagal! Ada kemungkinan konflik. Selesaikan secara manual.
    pause
    exit /b 1
)

echo.
echo [3/6] Install / update dependency Composer...
composer install --no-interaction --prefer-dist --optimize-autoloader
if %ERRORLEVEL% NEQ 0 (
    echo [WARNING] Composer install gagal atau tidak ada perubahan.
)

echo.
echo [4/6] Menjalankan migrasi database...
php artisan migrate --force
if %ERRORLEVEL% NEQ 0 (
    echo [WARNING] Migrasi gagal atau tidak ada migrasi baru.
)

echo.
echo [5/6] Membersihkan cache lama...
php artisan optimize:clear

echo.
echo [6/6] Rebuild cache aplikasi...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo ============================================
echo   SUKSES! Aplikasi lokal telah diperbarui.
echo ============================================
echo   Source : https://github.com/nungki246/bengkel
echo   Branch : main
echo   URL    : http://bengkel.test
echo ============================================
echo.
pause
