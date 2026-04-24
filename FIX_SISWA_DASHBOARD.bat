@echo off
cls
echo ============================================
echo      FIX SISWA DASHBOARD - ADD DENDA FIELDS
echo ============================================
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Clear All Cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
echo.
echo Step 2: Run Migration to Add Denda Fields...
php artisan migrate --force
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
echo Step 4: Create Siswa User...
php artisan tinker --execute="
$user = new \App\Models\User();
$user->name = 'Siswa';
$user->email = 'siswa@test.com';
$user->password = bcrypt('siswa123');
$user->role = 'siswa';
$user->save();
echo 'Siswa user created: siswa@test.com / siswa123';
"
echo.
echo Step 5: Add Sample Data...
php artisan tinker --execute="
\App\Models\Category::create(['nama' => 'Fiksi', 'deskripsi' => 'Buku-buku cerita fiksi']);
\App\Models\Category::create(['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku-buku non-fiksi']);
\App\Models\Book::create(['kode_buku' => 'BK001', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'stok' => 5, 'category_id' => 1]);
\App\Models\Book::create(['kode_buku' => 'BK002', 'judul' => 'Atomic Habits', 'penulis' => 'James Clear', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2018, 'stok' => 3, 'category_id' => 2]);
echo 'Sample data created!';
"
echo.
echo Step 6: Verify Denda Fields...
php artisan tinker --execute="
echo 'Loans table columns: ';
$columns = \Illuminate\Support\Facades\Schema::getColumnListing('loans');
foreach($columns as $col) {
    echo '- ' . $col . PHP_EOL;
}
"
echo.
echo Step 7: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
