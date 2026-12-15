@echo off
setlocal enabledelayedexpansion
title Open Store - Public Tunnel Launcher
cd /d "%~dp0"

echo ============================================================
echo   Open Store - Online Cepat via Cloudflare Tunnel
echo ============================================================
echo.

where php >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP tidak ditemukan di PATH.
    echo Buka terminal Laragon atau pastikan PHP sudah masuk PATH Windows.
    pause
    exit /b 1
)

set "CF_BIN="
where cloudflared >nul 2>&1
if not errorlevel 1 set "CF_BIN=cloudflared"
if "%CF_BIN%"=="" if exist "%ProgramFiles%\cloudflared\cloudflared.exe" set "CF_BIN=%ProgramFiles%\cloudflared\cloudflared.exe"
if "%CF_BIN%"=="" if exist "%ProgramFiles(x86)%\cloudflared\cloudflared.exe" set "CF_BIN=%ProgramFiles(x86)%\cloudflared\cloudflared.exe"

if "%CF_BIN%"=="" (
    echo [INFO] cloudflared belum terinstall. Menginstall lewat winget...
    winget install --id Cloudflare.cloudflared -e --accept-package-agreements --accept-source-agreements
    if exist "%ProgramFiles%\cloudflared\cloudflared.exe" set "CF_BIN=%ProgramFiles%\cloudflared\cloudflared.exe"
    if "%CF_BIN%"=="" if exist "%ProgramFiles(x86)%\cloudflared\cloudflared.exe" set "CF_BIN=%ProgramFiles(x86)%\cloudflared\cloudflared.exe"
    if "%CF_BIN%"=="" (
        echo.
        echo [INFO] Instalasi selesai. Tutup jendela ini lalu klik 2x start-public.bat lagi.
        pause
        exit /b 0
    )
)

echo [1/2] Menjalankan server Laravel di http://127.0.0.1:8000 ...
start "Open Store - Laravel Server" cmd /k "cd /d "%~dp0" && php artisan serve --host=127.0.0.1 --port=8000"

timeout /t 2 /nobreak >nul

echo [2/2] Membuka Cloudflare Quick Tunnel...
echo.
echo Tunggu beberapa detik sampai muncul link: https://xxxxx.trycloudflare.com
echo Bagikan link tersebut ke siapa saja! (Tekan Ctrl+C untuk berhenti)
echo ------------------------------------------------------------
echo.

"%CF_BIN%" tunnel --url http://127.0.0.1:8000

echo.
echo Tunnel dihentikan. Tutup juga jendela "Open Store - Laravel Server" jika sudah selesai.
pause
