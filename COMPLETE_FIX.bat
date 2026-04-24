@echo off
cls
echo ============================================
echo      COMPLETE FIX - DATA + LOGIN
echo ============================================
echo.
echo Step 1: Clear Cache...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.
echo Step 2: Fresh Database with ALL Data...
php artisan migrate:fresh --seed
echo.
echo Step 3: Verify Data Created...
echo Checking Books...
php artisan tinker --execute="echo 'Books count: ' . \App\Models\Book::count();"
echo.
echo Checking Users...
php artisan tinker --execute="echo 'Users count: ' . \App\Models\User::count();"
echo.
echo Step 4: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
