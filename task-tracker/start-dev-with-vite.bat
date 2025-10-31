@echo off
echo ========================================
echo WorkSphere - Starting Development with Hot Reload
echo ========================================
echo.

echo Starting Laravel server and Vite...
echo.
echo Laravel: http://localhost:8000
echo Vite: http://localhost:5173
echo.
echo Login Credentials:
echo - Admin: admin@local.test / Admin@1234
echo - PM: pm@local.test / Manager@1234
echo - Dev: dev@local.test / Dev@1234
echo - QA: qa@local.test / QA@1234
echo.
echo Press Ctrl+C to stop both servers
echo ========================================
echo.

start "Vite Dev Server" cmd /k "npm run dev"
timeout /t 3 /nobreak > nul
php artisan serve