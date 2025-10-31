@echo off
echo ========================================
echo WorkSphere - Starting Development Server
echo ========================================
echo.

echo Checking WAMP status...
echo Please ensure WAMP Server is running (green icon)
echo.

echo Starting Laravel development server...
echo.
echo Access your application at: http://localhost:8000
echo.
echo Login Credentials:
echo - Admin: admin@local.test / Admin@1234
echo - PM: pm@local.test / Manager@1234
echo - Dev: dev@local.test / Dev@1234
echo - QA: qa@local.test / QA@1234
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

php artisan serve