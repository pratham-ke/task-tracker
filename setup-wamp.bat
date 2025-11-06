@echo off
title Task Tracker CMS - Auto WAMP Setup
cls

:: =======================================
:: COLOR DEFINITIONS
:: =======================================
set "GREEN=[92m"
set "RED=[91m"
set "YELLOW=[93m"
set "BLUE=[94m"
set "RESET=[0m"

echo %BLUE%==============================================%RESET%
echo %GREEN%        Task Tracker CMS - Setup Script%RESET%
echo %YELLOW%     Laravel 11 | PHP 8.3 | WAMP Optimized%RESET%
echo %BLUE%==============================================%RESET%
echo.

:: =======================================
:: LOAD .env CREDENTIALS (STATIC BASED ON YOUR FILE)
:: =======================================
set DB_NAME=task_tracker
set DB_USER=root
set DB_PASS=
set DB_HOST=127.0.0.1

:: ADMIN ACCOUNT FROM YOUR SEEDERS (FIXED)
set ADMIN_EMAIL=admin@local.test
set ADMIN_PASS=Admin@1234

echo %YELLOW%Using Database: %DB_NAME%%RESET%
echo %YELLOW%Admin Account: %ADMIN_EMAIL%%RESET%
echo.

:: =======================================
:: Step 1: Check WAMP
:: =======================================
echo %BLUE%Step 1:%RESET% Ensure WAMP (Apache + MySQL) is running (GREEN icon)
pause

:: =======================================
:: Step 2: Composer Install
:: =======================================
echo.
echo %BLUE%Step 2:%RESET% Installing PHP dependencies...
call composer install --optimize-autoloader
if %errorlevel% neq 0 (
    echo %RED%Composer install FAILED!%RESET%
    pause
    exit /b 1
)
echo %GREEN%Composer install complete ✅%RESET%

:: =======================================
:: Step 3: Node Install
:: =======================================
echo.
echo %BLUE%Step 3:%RESET% Installing Node modules...
call npm install
if %errorlevel% neq 0 (
    echo %RED%NPM install FAILED!%RESET%
    pause
    exit /b 1
)
echo %GREEN%Node modules installed ✅%RESET%

:: =======================================
:: Step 4: .env Setup
:: =======================================
echo.
echo %BLUE%Step 4:%RESET% Creating .env if missing...
if not exist .env (
    copy .env.example .env >nul
    echo %GREEN%.env created ✅%RESET%
)

echo %BLUE%Updating .env database config...%RESET%
powershell -Command "(Get-Content .env) `
    -replace 'DB_DATABASE=.*', 'DB_DATABASE=%DB_NAME%' `
    -replace 'DB_USERNAME=.*', 'DB_USERNAME=%DB_USER%' `
    -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=%DB_PASS%' `
    | Set-Content .env"

echo %GREEN%.env updated ✅%RESET%

:: =======================================
:: Step 5: Key Generate
:: =======================================
echo.
echo %BLUE%Step 5:%RESET% Generating Application Key...
call php artisan key:generate --force
echo %GREEN%App key generated ✅%RESET%

:: =======================================
:: Step 6: Create Database
:: =======================================
echo.
echo %BLUE%Step 6:%RESET% Creating MySQL database (if not exists)...

mysql -u %DB_USER% -p%DB_PASS% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul

if %errorlevel% neq 0 (
    echo %RED%ERROR: Could not create database.%RESET%
    echo Check MySQL root password: %DB_PASS%
    pause
    exit /b 1
)

echo %GREEN%Database ready ✅%RESET%

:: =======================================
:: Step 7: Migrate + Seed
:: =======================================
echo.
echo %BLUE%Step 7:%RESET% Running migrations and seeders...
call php artisan migrate:fresh --seed --force
if %errorlevel% neq 0 (
    echo %RED%Migration/Seeding FAILED!%RESET%
    pause
    exit /b 1
)
echo %GREEN%Database migrated & seeded ✅%RESET%

:: =======================================
:: Step 8: Build Assets
:: =======================================
echo.
echo %BLUE%Step 8:%RESET% Building Vite assets...
call npm run build
if %errorlevel% neq 0 (
    echo %RED%Asset build FAILED!%RESET%
    pause
    exit /b 1
)
echo %GREEN%Assets built ✅%RESET%

:: =======================================
:: Step 9: Optimize
:: =======================================
echo.
echo %BLUE%Step 9:%RESET% Optimizing framework...
call php artisan optimize:clear
call php artisan config:cache
call php artisan route:cache
call php artisan view:cache
echo %GREEN%Optimization complete ✅%RESET%

:: =======================================
:: DONE
:: =======================================
echo.
echo %GREEN%==============================================%RESET%
echo %GREEN% ✅ SETUP COMPLETE — Task Tracker is Ready ✅ %RESET%
echo %GREEN%==============================================%RESET%
echo.
echo URL: http://127.0.0.1:8000
echo Login: %ADMIN_EMAIL%
echo Password: %ADMIN_PASS%
echo.
echo Starting Laravel server...
echo Press CTRL+C to stop.
echo.

call php artisan serve
pause
