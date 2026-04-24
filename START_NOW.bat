@echo off
cls
echo ============================================
echo      START LARAVEL SERVER NOW
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Kill All PHP Processes...
taskkill /f /im php.exe 2>nul
echo.
echo Step 2: Clear Cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.
echo Step 3: Start Server...
echo Server starting on http://localhost:8000
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
