<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        DB::table('books')->delete();
        DB::table('categories')->delete();

        // Create categories
        $categories = [
            ['nama_kategori' => 'Fiksi', 'deskripsi' => 'Buku-buku cerita fiksi'],
            ['nama_kategori' => 'Non-Fiksi', 'deskripsi' => 'Buku-buku non-fiksi'],
            ['nama_kategori' => 'Pendidikan', 'deskripsi' => 'Buku-buku pendidikan'],
            ['nama_kategori' => 'Teknologi', 'deskripsi' => 'Buku-buku teknologi'],
            ['nama_kategori' => 'Bisnis', 'deskripsi' => 'Buku-buku bisnis dan ekonomi'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Get category IDs
        $fiksiId = Category::where('nama_kategori', 'Fiksi')->first()->id;
        $nonFiksiId = Category::where('nama_kategori', 'Non-Fiksi')->first()->id;
        $pendidikanId = Category::where('nama_kategori', 'Pendidikan')->first()->id;
        $teknologiId = Category::where('nama_kategori', 'Teknologi')->first()->id;
        $bisnisId = Category::where('nama_kategori', 'Bisnis')->first()->id;

        // Create sample books
        $books = [
            [
                'kode_buku' => 'BK001',
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 5,
                'category_id' => $fiksiId,
            ],
            [
                'kode_buku' => 'BK002',
                'judul' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'penulis' => 'Yuval Noah Harari',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2016,
                'stok' => 3,
                'category_id' => $nonFiksiId,
            ],
            [
                'kode_buku' => 'BK003',
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2018,
                'stok' => 4,
                'category_id' => $pendidikanId,
            ],
            [
                'kode_buku' => 'BK004',
                'judul' => 'Clean Code',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2008,
                'stok' => 2,
                'category_id' => $teknologiId,
            ],
            [
                'kode_buku' => 'BK005',
                'judul' => 'The Lean Startup',
                'penulis' => 'Eric Ries',
                'penerbit' => 'Crown Business',
                'tahun_terbit' => 2011,
                'stok' => 3,
                'category_id' => $bisnisId,
            ],
            [
                'kode_buku' => 'BK006',
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2018,
                'stok' => 6,
                'category_id' => $pendidikanId,
            ],
            [
                'kode_buku' => 'BK007',
                'judul' => 'The Psychology of Money',
                'penulis' => 'Morgan Housel',
                'penerbit' => 'Harriman House',
                'tahun_terbit' => 2020,
                'stok' => 4,
                'category_id' => $bisnisId,
            ],
            [
                'kode_buku' => 'BK008',
                'judul' => 'Harry Potter and the Sorcerer\'s Stone',
                'penulis' => 'J.K. Rowling',
                'penerbit' => 'Scholastic',
                'tahun_terbit' => 1997,
                'stok' => 5,
                'category_id' => $fiksiId,
            ],
            [
                'kode_buku' => 'BK009',
                'judul' => 'Thinking, Fast and Slow',
                'penulis' => 'Daniel Kahneman',
                'penerbit' => 'Farrar, Straus and Giroux',
                'tahun_terbit' => 2011,
                'stok' => 2,
                'category_id' => $nonFiksiId,
            ],
            [
                'kode_buku' => 'BK010',
                'judul' => 'The Pragmatic Programmer',
                'penulis' => 'David Thomas, Andrew Hunt',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 1999,
                'stok' => 3,
                'category_id' => $teknologiId,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
