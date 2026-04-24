@echo off
cls
echo ============================================
echo      FINAL LOGIN FIX - SESUAI FOTO
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Reset Database...
php artisan migrate:fresh
echo.
echo Step 2: Create Users Sesuai Foto...
php artisan tinker --execute="
\App\Models\User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password123'), 'role' => 'admin']);
\App\Models\User::create(['name' => 'Siswa', 'email' => 'siswa@test.com', 'password' => bcrypt('password123'), 'role' => 'siswa']);
echo 'Users created!';
"
echo.
echo Step 3: Add Sample Data...
php artisan tinker --execute="
\App\Models\Category::create(['nama' => 'Fiksi', 'deskripsi' => 'Buku fiksi']);
\App\Models\Category::create(['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku non-fiksi']);
\App\Models\Book::create(['kode_buku' => 'BK001', 'judul' => 'Test Book', 'penulis' => 'Test Author', 'penerbit' => 'Test Publisher', 'tahun' => 2024, 'kondisi' => 'Baik', 'stok' => 5, 'category_id' => 1]);
echo 'Data created!';
"
echo.
echo Step 4: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
