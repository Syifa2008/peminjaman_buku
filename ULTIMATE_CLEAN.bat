@echo off
cls
echo ============================================
echo      ULTIMATE CLEAN - HAPUS KONDISI TOTAL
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
echo Step 2: Fresh Database Setup...
php artisan migrate:fresh --force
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
echo Step 4: Add Categories and Books...
php artisan tinker --execute="
\App\Models\Category::create(['nama' => 'Fiksi', 'deskripsi' => 'Buku-buku cerita fiksi']);
\App\Models\Category::create(['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku-buku non-fiksi']);
\App\Models\Category::create(['nama' => 'Pendidikan', 'deskripsi' => 'Buku-buku pendidikan']);
\App\Models\Book::create(['kode_buku' => 'BK001', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'stok' => 5, 'category_id' => 1]);
\App\Models\Book::create(['kode_buku' => 'BK002', 'judul' => 'Atomic Habits', 'penulis' => 'James Clear', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2018, 'stok' => 3, 'category_id' => 2]);
echo 'Sample data created!';
"
echo.
echo Step 5: Verify No Kondisi Field...
php artisan tinker --execute="
$books = \App\Models\Book::all();
foreach($books as $book) {
    echo 'Book ID: ' . $book->id . ', Fields: ' . implode(', ', array_keys($book->toArray()));
    echo PHP_EOL;
}
"
echo.
echo Step 6: Check Database Structure...
php artisan tinker --execute="
echo 'Books table columns: ';
$columns = \Illuminate\Support\Facades\Schema::getColumnListing('books');
foreach($columns as $col) {
    echo '- ' . $col . PHP_EOL;
}
"
echo.
echo Step 7: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
