@echo off
cls
echo ============================================
echo      CREATE TABLES - FIX DATABASE
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Clear Cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.
echo Step 2: Run All Migrations...
php artisan migrate
echo.
echo Step 3: Create Admin User...
php artisan tinker --execute="
$user = new \App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@test.com';
$user->password = bcrypt('123456');
$user->role = 'admin';
$user->save();
echo 'Admin user created!';
"
echo.
echo Step 4: Add Sample Data...
php artisan tinker --execute="
\App\Models\Category::create(['nama' => 'Fiksi', 'deskripsi' => 'Buku fiksi']);
\App\Models\Category::create(['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku non-fiksi']);
\App\Models\Book::create(['kode_buku' => 'BK001', 'judul' => 'Test Book', 'penulis' => 'Test Author', 'penerbit' => 'Test Publisher', 'tahun' => 2024, 'kondisi' => 'Baik', 'stok' => 5, 'category_id' => 1]);
echo 'Sample data created!';
"
echo.
echo Step 5: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
