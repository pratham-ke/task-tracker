@echo off
echo ========================================
echo Task Tracker CMS - WAMP Setup Script
echo ========================================
echo.

echo Step 1: Installing PHP dependencies...
call composer install
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed!
    pause
    exit /b 1
)

echo.
echo Step 2: Installing Node dependencies...
call npm install
if %errorlevel% neq 0 (
    echo ERROR: NPM install failed!
    pause
    exit /b 1
)

echo.
echo Step 3: Setting up environment...
if not exist .env (
    copy .env.example .env
    echo Environment file created from example
)

echo.
echo Step 4: Generating application key...
call php artisan key:generate
if %errorlevel% neq 0 (
    echo ERROR: Key generation failed!
    pause
    exit /b 1
)

echo.
echo Step 5: Building assets...
call npm run build
if %errorlevel% neq 0 (
    echo ERROR: Asset build failed!
    pause
    exit /b 1
)

echo.
echo Step 6: Checking environment...
call php artisan env:check

echo.
echo ========================================
echo SETUP COMPLETE!
echo ========================================
echo.
echo NEXT STEPS:
echo 1. Start WAMP Server (ensure green icon)
echo 2. Open phpMyAdmin: http://localhost/phpmyadmin
echo 3. Create database 'task_tracker'
echo 4. Run: php artisan migrate --seed
echo 5. Run: php artisan serve
echo 6. Access: http://localhost:8000
echo.
echo LOGIN CREDENTIALS:
echo Admin: admin@local.test / Admin@1234
echo PM: pm@local.test / Manager@1234
echo Dev: dev@local.test / Dev@1234
echo QA: qa@local.test / QA@1234
echo.
pause