<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Loans Table Columns:\n";
echo "====================\n";

$columns = Schema::getColumnListing('loans');
foreach ($columns as $column) {
    echo "- " . $column . "\n";
}

echo "\n\nSample Loans Data:\n";
echo "==================\n";

$loans = DB::table('loans')->limit(3)->get();
foreach ($loans as $loan) {
    echo "ID: " . $loan->id . " - Status: " . ($loan->status ?? 'NULL') . " - User: " . $loan->user_id . " - Book: " . $loan->book_id . "\n";
}
