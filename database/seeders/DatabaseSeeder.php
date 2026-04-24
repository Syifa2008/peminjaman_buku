<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed books and categories
        $this->call(BooksSeeder::class);

        // Create test users
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::firstOrCreate(['email' => 'siswa@example.com'], [
            'name' => 'Siswa Test',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);
    }
}
