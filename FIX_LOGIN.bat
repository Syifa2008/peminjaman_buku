@echo off
cls
echo ============================================
echo      FIX LOGIN PROBLEM
echo ============================================
echo.
echo Step 1: Clear Cache...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.
echo Step 2: Reset Database...
php artisan migrate:fresh --seed
echo.
echo Step 3: Create Admin User...
php artisan tinker --execute="
$user = new \App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@test.com';
$user->password = bcrypt('admin123');
$user->role = 'admin';
$user->save();
echo 'Admin user created: admin@test.com / admin123';
"
echo.
echo Step 4: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
