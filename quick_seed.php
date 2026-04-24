<?php

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

// Get users and books
$siswa = User::where('email', 'siswa@example.com')->first();
$books = Book::all();

echo "Found student: " . ($siswa ? $siswa->name : 'None') . "\n";
echo "Found books: " . $books->count() . "\n";

if ($siswa && $books->count() > 0) {
    // Create pending loans
    for ($i = 0; $i < 2; $i++) {
        $book = $books->random();
        DB::table('loans')->insert([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays($i + 1),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    
    // Create active loans
    for ($i = 0; $i < 2; $i++) {
        $book = $books->random();
        DB::table('loans')->insert([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays($i + 3),
            'tanggal_kembali_target' => now()->addDays(7),
            'status' => 'dipinjam',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    
    // Create returned loans
    for ($i = 0; $i < 2; $i++) {
        $book = $books->random();
        DB::table('loans')->insert([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays($i + 5),
            'tanggal_kembali' => now()->subDays($i + 2),
            'status' => 'sudah dikembalikan',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    
    echo "Sample loans created successfully!\n";
} else {
    echo "Cannot create sample data - missing user or books!\n";
}
