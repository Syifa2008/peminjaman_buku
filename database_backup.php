<?php

/**
 * Database Backup Script
 * Run this script before migration to backup your data
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Create backup directory
$backupDir = __DIR__ . '/database_backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$timestamp = date('Y-m-d_H-i-s');

echo "=== DATABASE BACKUP STARTED ===\n";
echo "Timestamp: $timestamp\n\n";

// Backup users table
if (Schema::hasTable('users')) {
    $users = DB::table('users')->get()->toArray();
    file_put_contents($backupDir . "/users_$timestamp.json", json_encode($users, JSON_PRETTY_PRINT));
    echo "Users table backed up: " . count($users) . " records\n";
}

// Backup categories table
if (Schema::hasTable('categories')) {
    $categories = DB::table('categories')->get()->toArray();
    file_put_contents($backupDir . "/categories_$timestamp.json", json_encode($categories, JSON_PRETTY_PRINT));
    echo "Categories table backed up: " . count($categories) . " records\n";
}

// Backup tools table (if exists)
if (Schema::hasTable('tools')) {
    $tools = DB::table('tools')->get()->toArray();
    file_put_contents($backupDir . "/tools_$timestamp.json", json_encode($tools, JSON_PRETTY_PRINT));
    echo "Tools table backed up: " . count($tools) . " records\n";
}

// Backup books table (if exists)
if (Schema::hasTable('books')) {
    $books = DB::table('books')->get()->toArray();
    file_put_contents($backupDir . "/books_$timestamp.json", json_encode($books, JSON_PRETTY_PRINT));
    echo "Books table backed up: " . count($books) . " records\n";
}

// Backup loans table
if (Schema::hasTable('loans')) {
    $loans = DB::table('loans')->get()->toArray();
    file_put_contents($backupDir . "/loans_$timestamp.json", json_encode($loans, JSON_PRETTY_PRINT));
    echo "Loans table backed up: " . count($loans) . " records\n";
}

// Backup activity logs table
if (Schema::hasTable('activity_logs')) {
    $logs = DB::table('activity_logs')->get()->toArray();
    file_put_contents($backupDir . "/activity_logs_$timestamp.json", json_encode($logs, JSON_PRETTY_PRINT));
    echo "Activity logs table backed up: " . count($logs) . " records\n";
}

// Backup denda payments table
if (Schema::hasTable('denda_payments')) {
    $payments = DB::table('denda_payments')->get()->toArray();
    file_put_contents($backupDir . "/denda_payments_$timestamp.json", json_encode($payments, JSON_PRETTY_PRINT));
    echo "Denda payments table backed up: " . count($payments) . " records\n";
}

echo "\n=== BACKUP COMPLETED ===\n";
echo "Backup files saved to: $backupDir\n";
echo "You can now safely run the migration.\n";

// Create restore script
$restoreScript = "<?php\n";
$restoreScript .= "// Restore script for backup_$timestamp\n";
$restoreScript .= "// Run this if migration fails and you need to restore data\n\n";

foreach (['users', 'categories', 'tools', 'books', 'loans', 'activity_logs', 'denda_payments'] as $table) {
    $restoreScript .= "// Restore $table table\n";
    $restoreScript .= "\$data = json_decode(file_get_contents('$backupDir/{$table}_$timestamp.json'), true);\n";
    $restoreScript .= "foreach (\$data as \$item) {\n";
    $restoreScript .= "    DB::table('$table')->insert(\$item);\n";
    $restoreScript .= "}\n\n";
}

file_put_contents($backupDir . "/restore_$timestamp.php", $restoreScript);
echo "Restore script created: restore_$timestamp.php\n";
