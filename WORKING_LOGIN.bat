@echo off
cls
echo ============================================
echo      WORKING LOGIN FIX
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Clear Everything...
php artisan migrate:fresh
echo.
echo Step 2: Create Admin User (Manual Method)...
php artisan tinker --execute="
$user = new \App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@test.com';
$user->password = bcrypt('admin123');
$user->role = 'admin';
$user->save();
echo 'Admin user created with email: admin@test.com';
"
echo.
echo Step 3: Verify User Exists...
php artisan tinker --execute="
$user = \App\Models\User::where('email', 'admin@test.com')->first();
if ($user) {
    echo 'User found: ' . $user->name . ' (' . $user->email . ')';
} else {
    echo 'User NOT found!';
}
"
echo.
echo Step 4: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
