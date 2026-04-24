<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Fiksi', 'deskripsi' => 'Buku-buku cerita fiksi dan novel'],
            ['nama_kategori' => 'Non-Fiksi', 'deskripsi' => 'Buku-buku pengetahuan dan fakta'],
            ['nama_kategori' => 'Pendidikan', 'deskripsi' => 'Buku pelajaran dan pendidikan'],
            ['nama_kategori' => 'Sains & Teknologi', 'deskripsi' => 'Buku tentang sains dan teknologi'],
            ['nama_kategori' => 'Bisnis & Ekonomi', 'deskripsi' => 'Buku tentang bisnis dan ekonomi'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                ['deskripsi' => $category['deskripsi']]
            );
        }
    }
}
