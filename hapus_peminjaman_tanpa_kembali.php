<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Cari data peminjaman yang tidak memiliki tanggal kembali
echo "Mencari data peminjaman yang tidak memiliki tanggal kembali...\n";

$loansWithoutReturn = \App\Models\Loan::whereIn('status', ['dipinjam', 'sudah dikembalikan'])
    ->whereNull('tanggal_kembali')
    ->get();

if ($loansWithoutReturn->isEmpty()) {
    echo "Tidak ada data peminjaman tanpa tanggal kembali.\n";
} else {
    echo "Ditemukan " . $loansWithoutReturn->count() . " data peminjaman tanpa tanggal kembali:\n";
    
    foreach ($loansWithoutReturn as $loan) {
        echo "- ID: {$loan->id}, User: {$loan->user->name}, Buku: {$loan->book->judul}, Status: {$loan->status}\n";
    }
    
    echo "\nMenghapus data peminjaman tanpa tanggal kembali...\n";
    
    foreach ($loansWithoutReturn as $loan) {
        // Kembalikan stok buku jika statusnya dipinjam
        if ($loan->status === 'dipinjam') {
            $book = $loan->book;
            $currentStok = $book->stok;
            $book->increment('stok', $loan->jumlah);
            
            echo "- Mengembalikan stok buku '{$book->judul}' dari {$currentStok} menjadi {$book->stok}\n";
        }
        
        // Hapus data peminjaman
        $loan->delete();
        echo "✓ Data peminjaman ID {$loan->id} telah dihapus\n";
    }
    
    echo "\n✅ Berhasil menghapus " . $loansWithoutReturn->count() . " data peminjaman tanpa tanggal kembali.\n";
}

// Cek sisa data peminjaman tanpa tanggal kembali
$remainingWithoutReturn = \App\Models\Loan::whereIn('status', ['dipinjam', 'sudah dikembalikan'])
    ->whereNull('tanggal_kembali')
    ->count();
echo "Sisa data peminjaman tanpa tanggal kembali: {$remainingWithoutReturn}\n";

// Tampilkan total data peminjaman yang tersisa
$totalRemaining = \App\Models\Loan::whereIn('status', ['dipinjam', 'sudah dikembalikan'])->count();
echo "Total data peminjaman tersisa: {$totalRemaining}\n";
?>
