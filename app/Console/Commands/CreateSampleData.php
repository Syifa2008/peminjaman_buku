<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;

class CreateSampleData extends Command
{
    protected $signature = 'create:sample-data';
    protected $description = 'Create sample loan data for testing';

    public function handle()
    {
        $this->info('Creating sample data...');
        
        $siswa = User::where('email', 'siswa@example.com')->first();
        $books = Book::all();
        
        if (!$siswa) {
            $this->error('Student user not found!');
            return;
        }
        
        if ($books->count() === 0) {
            $this->error('No books found!');
            return;
        }
        
        // Create pending loans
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
        
        // Create active loans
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
        
        // Create returned loans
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
        
        $this->info('Sample data created successfully!');
        $this->info('- 2 pending loans');
        $this->info('- 2 active loans');
        $this->info('- 2 returned loans');
    }
}
