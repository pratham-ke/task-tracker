@echo off
echo ========================================
echo WorkSphere CMS - WAMP Setup Script
echo Laravel 12.36.0 with PHP 8.3
echo ========================================
echo.

echo Step 1: Checking WAMP Services...
echo Please ensure WAMP Server is running (green icon)
pause

echo.
echo Step 2: Installing PHP dependencies...
call composer install --optimize-autoloader
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed!
    pause
    exit /b 1
)

echo.
echo Step 3: Installing Node dependencies...
call npm install
if %errorlevel% neq 0 (
    echo ERROR: NPM install failed!
    pause
    exit /b 1
)

echo.
echo Step 4: Setting up environment...
if not exist .env (
    copy .env.example .env
    echo Environment file created from example
)

echo.
echo Step 5: Generating application key...
call php artisan key:generate --force
if %errorlevel% neq 0 (
    echo ERROR: Key generation failed!
    pause
    exit /b 1
)

echo.
echo Step 6: Setting up database...
call php artisan db:setup
if %errorlevel% neq 0 (
    echo ERROR: Database setup failed!
    echo Please check WAMP MySQL service and try again
    pause
    exit /b 1
)

echo.
echo Step 7: Running migrations and seeders...
call php artisan migrate:fresh --seed --force
if %errorlevel% neq 0 (
    echo ERROR: Migration failed!
    pause
    exit /b 1
)

echo.
echo Step 8: Building assets...
call npm run build
if %errorlevel% neq 0 (
    echo ERROR: Asset build failed!
    pause
    exit /b 1
)

echo.
echo Step 9: Optimizing application...
call php artisan optimize:clear
call php artisan config:cache
call php artisan route:cache
call php artisan view:cache

echo.
echo ========================================
echo SETUP COMPLETE! 🎉
echo ========================================
echo.
echo Your WorkSphere CMS is ready!
echo.
echo ACCESS INFORMATION:
echo URL: http://localhost:8000
echo.
echo LOGIN CREDENTIALS:
echo Admin: admin@example.com
echo Password: 12345678
echo.
echo STARTING SERVER...
echo Press Ctrl+C to stop the server
echo.
call php artisan serve
pause