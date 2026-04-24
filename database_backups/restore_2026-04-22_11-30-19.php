<?php
// Restore script for backup_2026-04-22_11-30-19
// Run this if migration fails and you need to restore data

// Restore users table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/users_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('users')->insert($item);
}

// Restore categories table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/categories_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('categories')->insert($item);
}

// Restore tools table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/tools_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('tools')->insert($item);
}

// Restore books table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/books_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('books')->insert($item);
}

// Restore loans table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/loans_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('loans')->insert($item);
}

// Restore activity_logs table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/activity_logs_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('activity_logs')->insert($item);
}

// Restore denda_payments table
$data = json_decode(file_get_contents('C:\laragon\www\peminjaman_buku/database_backups/denda_payments_2026-04-22_11-30-19.json'), true);
foreach ($data as $item) {
    DB::table('denda_payments')->insert($item);
}

