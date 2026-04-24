<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\DendaPaymentController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

// DEBUG ROUTE
Route::get('/debug-user', function () {
    if (!auth()->check()) {
        return "Not logged in";
    }
    $user = auth()->user();
    return "User: {$user->name}, Email: {$user->email}, Role: " . ($user->role ?? 'NULL');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT SESUAI ROLE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($user->role === 'siswa') {
        return redirect('/siswa/dashboard');
    }

    abort(403, 'Role tidak valid');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // DATA BUKU
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // PEMINJAMAN
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        
    // SETUJU PERMINTAAN (Untuk menampilkan peminjaman yang diajukan siswa)
    Route::get('/loan-requests', [LoanController::class, 'requests'])->name('loans.requests');
    Route::patch('/loan-requests/{loan}/approve', [LoanController::class, 'approveRequest'])->name('loans.approve-request');
    Route::post('/loan-requests/{loan}/reject', [LoanController::class, 'rejectRequest'])->name('loans.reject-request');
    
    // KEMBALIKAN BUKU
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');

    // PENGEMBALIAN
    Route::get('/returns', [LoanController::class, 'returns'])->name('returns.index');
    Route::post('/returns/{loan}', [LoanController::class, 'processReturn'])->name('returns.process');

    // KATEGORI
    Route::resource('categories', CategoryController::class);

    // MANAJEMEN USER
    Route::resource('users', UserController::class);

    // LOG AKTIVITAS
    Route::get('/activity-logs', function () {
        $logs = \App\Models\ActivityLog::orderBy('created_at', 'desc')->paginate(20);
        return view('activity-logs.index', compact('logs'));
    })->name('activity-logs.index');

    
    // VALIDASI PENGEMBALIAN (FITUR PETUGAS)
    Route::get('/validate-returns', [PetugasController::class, 'validateReturnIndex'])->name('admin.validate-returns');
    Route::post('/loans/{loan}/validate-return', [PetugasController::class, 'validateReturn'])->name('admin.validate-return');
    Route::post('/loans/{loan}/mark-lunas', [PetugasController::class, 'markDendaLunas'])->name('admin.mark-denda-lunas');

    // LAPORAN (FITUR PETUGAS)
    Route::get('/reports', [PetugasController::class, 'reports'])->name('admin.reports');
    Route::get('/laporan-peminjaman', [PetugasController::class, 'laporanPeminjaman'])->name('admin.laporan-peminjaman');

    
    // VERIFIKASI PEMBAYARAN DENDA (FITUR PETUGAS)
    Route::get('/verify-denda-payments', [DendaPaymentController::class, 'pendingList'])->name('admin.verify-denda-payments');
    Route::post('/denda-payments/{dendaPayment}/verify', [DendaPaymentController::class, 'verify'])->name('admin.verify-denda-payment');

    // DAFTAR BUKU (FITUR PETUGAS)
    Route::get('/petugas/books', [PetugasController::class, 'booksIndex'])->name('admin.petugas-books');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');

    // SISWA - DAFTAR BUKU
    Route::get('/siswa/books', function () {
        $query = \App\Models\Book::with('category');
        
        // Search functionality
        if (request()->has('search') && !empty(request('search'))) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%')
                  ->orWhere('penulis', 'LIKE', '%' . $search . '%')
                  ->orWhere('penerbit', 'LIKE', '%' . $search . '%');
            });
        }
        
        // Filter by category
        if (request()->has('category') && !empty(request('category'))) {
            $query->where('category_id', request('category'));
        }
        
        // Filter by availability
        if (request()->has('available') && request('available') === 'yes') {
            $query->where('stok', '>', 0);
        }
        
        $books = $query->get();
        $categories = \App\Models\Category::all();
        
        return view('siswa.books', compact('books', 'categories'));
    })->name('siswa.books');

    // SISWA - PEMINJAMAN
    Route::get('/siswa/loans/create', function () {
        $books = \App\Models\Book::where('stok', '>', 0)->get();
        return view('siswa.create-loan', compact('books'));
    })->name('siswa.loans.create');
    Route::post('/siswa/loans', [LoanController::class, 'store'])->name('siswa.loans.store');
    Route::patch('/siswa/loans/{loan}/alasan', [LoanController::class, 'updateAlasan'])->name('siswa.loans.alasan');
    Route::patch('/siswa/loans/{loan}/kembalikan', [LoanController::class, 'kembalikanBuku'])->name('siswa.loans.kembalikan');
    Route::get('/siswa/loans', function () {
        $loans = \App\Models\Loan::where('user_id', auth()->id())->get();
        return view('siswa.loans', compact('loans'));
    })->name('siswa.loans.index');
    
    // SISWA - RIWAYAT PEMINJAMAN
    Route::get('/siswa/riwayat-peminjaman', function () {
        // Cek apakah ada data riwayat, jika tidak ada buat sample data
        $testHistory = \App\Models\Loan::where('user_id', auth()->id())
            ->whereIn('status', ['selesai', 'rusak'])
            ->get();
        
        if ($testHistory->isEmpty()) {
            // Buat sample data untuk testing
            $user = auth()->user();
            $book = \App\Models\Book::first();
            
            if ($user && $book) {
                // Buat sample loan dengan status 'selesai'
                \App\Models\Loan::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => now()->subDays(14),
                    'tanggal_kembali' => now()->subDays(7),
                    'tanggal_kembali_target' => now()->subDays(7),
                    'kondisi_buku' => 'baik',
                    'status' => 'selesai',
                    'created_at' => now()->subDays(14),
                    'updated_at' => now()->subDays(7),
                ]);
                
                // Buat sample loan dengan status 'rusak'
                \App\Models\Loan::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => now()->subDays(21),
                    'tanggal_kembali' => now()->subDays(14),
                    'tanggal_kembali_target' => now()->subDays(14),
                    'kondisi_buku' => 'rusak',
                    'status' => 'rusak',
                    'created_at' => now()->subDays(21),
                    'updated_at' => now()->subDays(14),
                ]);
            }
        }
        
        $historyLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->whereIn('status', ['selesai', 'rusak'])
            ->with('book')
            ->orderBy('tanggal_kembali', 'desc')
            ->paginate(20);
        
        return view('siswa.riwayat-peminjaman', compact('historyLoans'));
    })->name('siswa.riwayat-peminjaman');

    // SISWA - PEMBAYARAN DENDA
    Route::get('/siswa/denda-payments', [DendaPaymentController::class, 'index'])->name('siswa.denda-payments.index');
    Route::get('/siswa/denda-payments/create/{loan}', [DendaPaymentController::class, 'create'])->name('siswa.denda-payments.create');
    Route::post('/siswa/denda-payments/pay-now', [DendaPaymentController::class, 'payNow'])->name('siswa.denda-payments.pay-now');
    Route::post('/siswa/denda-payments/{loan}', [DendaPaymentController::class, 'store'])->name('siswa.denda-payments.store');
    Route::get('/siswa/denda-payments/{dendaPayment}', [DendaPaymentController::class, 'show'])->name('siswa.denda-payments.show');
    Route::get('/siswa/denda-payments/{dendaPayment}/cetak', [DendaPaymentController::class, 'cetakBuktiPembayaran'])->name('siswa.denda-payments.cetak');
});


require __DIR__.'/auth.php';

    