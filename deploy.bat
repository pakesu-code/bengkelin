@echo off
title Deploy Lokal ke GitHub

echo.
echo ============================================
echo   DEPLOY: Lokal ke GitHub (nungki246/bengkel)
echo ============================================
echo.

cd /d "C:\www\bengkel"

:: Ambil versi terakhir dari git tag
set LAST_TAG=v0.0.0
for /f "delims=" %%T in ('git tag --sort=-version:refname 2^>nul') do (
    set LAST_TAG=%%T
    goto :got_tag
)
:got_tag

:: Parse MAJOR.MINOR.PATCH
for /f "tokens=1,2,3 delims=." %%A in ("%LAST_TAG:v=%") do (
    set MAJOR=%%A
    set MINOR=%%B
    set PATCH=%%C
)

:: Hitung versi baru untuk setiap tipe
set /a PATCH_NEW=%PATCH% + 1
set /a MINOR_NEW=%MINOR% + 1
set /a MAJOR_NEW=%MAJOR% + 1

echo   Versi saat ini   : %LAST_TAG%
echo.
echo   Pilih jenis update:
echo     [1] PATCH  - Bug fix / tweak kecil     : v%MAJOR%.%MINOR%.%PATCH_NEW%  (default)
echo     [2] MINOR  - Fitur baru                : v%MAJOR%.%MINOR_NEW%.0
echo     [3] MAJOR  - Breaking change           : v%MAJOR_NEW%.0.0
echo.
set /p BUMP_TYPE=Pilih [1/2/3], tekan Enter untuk default (1): 

if "%BUMP_TYPE%"=="2" (
    set MAJOR=%MAJOR%
    set MINOR=%MINOR_NEW%
    set PATCH=0
) else if "%BUMP_TYPE%"=="3" (
    set MAJOR=%MAJOR_NEW%
    set MINOR=0
    set PATCH=0
) else (
    set PATCH=%PATCH_NEW%
)

set NEW_VERSION=v%MAJOR%.%MINOR%.%PATCH%

echo.
echo   Versi baru : %NEW_VERSION%
echo.

:: Pesan commit
set DEFAULT_MSG=Release %NEW_VERSION%
set /p COMMIT_MSG=Pesan commit (Enter = "%DEFAULT_MSG%"): 
if "%COMMIT_MSG%"=="" set COMMIT_MSG=%DEFAULT_MSG%

echo.
echo   Versi  : %NEW_VERSION%
echo   Pesan  : %COMMIT_MSG%
echo.
set /p CONFIRM=Lanjutkan deploy? (Y/N): 
if /i "%CONFIRM%" NEQ "Y" (
    echo Dibatalkan.
    pause
    exit /b 0
)

echo.
echo [1/5] Staging semua perubahan...
git add .

echo.
echo [2/5] Membuat commit...
git commit -m "%COMMIT_MSG% [%NEW_VERSION%]"

echo.
echo [3/5] Membuat tag %NEW_VERSION%...
git tag -a %NEW_VERSION% -m "Release %NEW_VERSION%"
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal membuat tag! Tag mungkin sudah ada.
    pause
    exit /b 1
)

echo.
echo [4/5] Push commit ke branch main...
git push origin main
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal push commit!
    git tag -d %NEW_VERSION%
    pause
    exit /b 1
)

echo.
echo [5/5] Push tag %NEW_VERSION% ke GitHub...
git push origin %NEW_VERSION%
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal push tag!
    pause
    exit /b 1
)

echo.
echo ============================================
echo   SUKSES! Deploy selesai.
echo ============================================
echo   Versi  : %NEW_VERSION%
echo   Remote : https://github.com/nungki246/bengkel
echo   Tag    : https://github.com/nungki246/bengkel/releases/tag/%NEW_VERSION%
echo ============================================
echo.
pause
