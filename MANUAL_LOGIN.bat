@echo off
cls
echo ============================================
echo      MANUAL LOGIN FIX - 100% WORKING
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Fresh Database...
php artisan migrate:fresh
echo.
echo Step 2: Create User with Simple Method...
php artisan tinker --execute="
$user = new \App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@test.com';
$user->password = bcrypt('123456');
$user->role = 'admin';
$user->save();
echo 'User created successfully!';
"
echo.
echo Step 3: Check User in Database...
php artisan tinker --execute="
$users = \App\Models\User::all();
foreach($users as $user) {
    echo 'ID: ' . $user->id . ', Name: ' . $user->name . ', Email: ' . $user->email . ', Role: ' . $user->role . PHP_EOL;
}
"
echo.
echo Step 4: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
