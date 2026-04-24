<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Book;
use App\Models\Loan;

// Create sample loans
$siswa = User::where('email', 'siswa@example.com')->first();
$books = Book::all();

if ($siswa && $books->count() > 0) {
    // Create some pending loans
    for ($i = 0; $i < 2; $i++) {
        $book = $books->random();
        Loan::create([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays($i + 1),
            'status' => 'pending'
        ]);
    }
    
    // Create some active loans
    for ($i = 0; $i < 2; $i++) {
        $book = $books->random();
        Loan::create([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays($i + 3),
            'tanggal_kembali_target' => now()->addDays(7),
            'status' => 'dipinjam'
        ]);
    }
    
    // Create some returned loans
    for ($i = 0; $i < 2; $i++) {
        $book = $books->random();
        Loan::create([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays($i + 5),
            'tanggal_kembali' => now()->subDays($i + 2),
            'status' => 'sudah dikembalikan'
        ]);
    }
    
    echo "Sample data created successfully!\n";
    echo "- 2 pending loans\n";
    echo "- 2 active loans\n"; 
    echo "- 2 returned loans\n";
} else {
    echo "No student user or books found!\n";
}
