@echo off
cls
echo ============================================
echo      LOGIN CONNECTION FIX
echo ============================================
echo.
echo Step 1: Clear All Cache...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
echo.
echo Step 2: Reset Database Completely...
php artisan migrate:fresh
echo.
echo Step 3: Create Users Manually...
php artisan tinker --execute="
$user = new \App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@test.com';
$user->password = bcrypt('admin123');
$user->role = 'admin';
$user->save();

$user = new \App\Models\User();
$user->name = 'Siswa';
$user->email = 'siswa@test.com';
$user->password = bcrypt('siswa123');
$user->role = 'siswa';
$user->save();

echo 'Users created successfully!';
"
echo.
echo Step 4: Seed Books and Categories...
php artisan db:seed --class=BooksSeeder
echo.
echo Step 5: Verify Login Data...
php artisan tinker --execute="
echo 'Total Users: ' . \App\Models\User::count();
echo 'Admin exists: ' . (\App\Models\User::where('email', 'admin@test.com')->exists() ? 'YES' : 'NO');
echo 'Siswa exists: ' . (\App\Models\User::where('email', 'siswa@test.com')->exists() ? 'YES' : 'NO');
"
echo.
echo Step 6: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
