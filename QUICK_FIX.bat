@echo off
cls
echo ============================================
echo      QUICK FIX - INTERNET ERROR
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Kill All PHP Processes...
taskkill /f /im php.exe 2>nul
echo.
echo Step 2: Clear All Cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
echo.
echo Step 3: Check Laravel Installation...
php artisan --version
echo.
echo Step 4: Start Server on Different Port...
echo Starting server on port 8001...
start http://localhost:8001
php artisan serve --host=127.0.0.1 --port=8001
