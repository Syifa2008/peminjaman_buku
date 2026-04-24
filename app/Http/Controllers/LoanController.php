<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // Tampilkan peminjaman (hanya dipinjam dan sudah dikembalikan)
    public function index()
    {
        $loans = Loan::with('book', 'user')
            ->whereIn('status', ['dipinjam', 'sudah dikembalikan'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('loans.index', compact('loans'));
    }

    
    // Form peminjaman
    public function create()
    {
        $books = Book::all();
        return view('loans.create', compact('books'));
    }

    // USER mengajukan peminjaman (status = pending)
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date'
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($request->jumlah > $book->stok) {
            return back()->with('error', 'Stok tidak cukup');
        }

        // Cek apakah user siswa atau admin
        $isAdmin = auth()->user()->role === 'admin';
        $redirectRoute = $isAdmin ? 'loans.index' : 'siswa.loans.index';

        // Jangan set deadline di sini, petugas yang akan set saat approve
        Loan::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'pending'
        ]);
        
        // Catat aktivitas
        ActivityHelper::log('CREATE_PEMINJAMAN', "Ajukan peminjaman buku: {$book->judul}");

        return redirect()->route($redirectRoute)->with('success', 'Peminjaman berhasil diajukan, menunggu persetujuan');
    }

    // PETUGAS menyetujui peminjaman + set deadline
    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'durasi_hari' => 'required|integer|min:1|max:90'
        ]);

        $loan = Loan::findOrFail($id);
        $book = $loan->book;

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman sudah diproses');
        }

        if ($loan->jumlah > $book->stok) {
            return back()->with('error', 'Stok tidak cukup');
        }

        try {
            // Set deadline berdasarkan input durasi
            $tanggal_pinjam = \Carbon\Carbon::parse($loan->tanggal_pinjam);
            $tanggal_kembali_target = $tanggal_pinjam->copy()->addDays($validated['durasi_hari']);

            $loan->update([
                'status' => 'dipinjam',
                'tanggal_kembali_target' => $tanggal_kembali_target
            ]);

            $book->decrement('stok', $loan->jumlah);

            ActivityHelper::log('APPROVE_PEMINJAMAN', "Setujui peminjaman {$book->judul} sampai " . $tanggal_kembali_target->format('d M Y'));

            return back()->with('success', 'Peminjaman buku disetujui sampai ' . $tanggal_kembali_target->format('d M Y'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ADMIN menolak peminjaman
    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->status = 'rejected';
        $loan->save();

        return back()->with('success', 'Peminjaman ditolak');
    }

    // ADMIN memproses pengembalian
    public function return($id)
    {
        try {
            $loan = Loan::findOrFail($id);

            if ($loan->status !== 'dipinjam') {
                return back()->with('error', 'Peminjaman ini tidak bisa dikembalikan');
            }

            $book = $loan->book;
            $book->increment('stok', $loan->jumlah);

            $loan->update([
                'status' => 'sudah dikembalikan',
                'tanggal_kembali' => now()
            ]);

            return back()->with('success', 'Buku berhasil dikembalikan');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Halaman pengembalian
    public function returns()
    {
        // Cek apakah ada data testing, jika tidak ada buat sample data
        $testLoans = Loan::whereIn('status', ['dikembalikan', 'dipinjam'])->get();
        
        if ($testLoans->isEmpty()) {
            // Buat sample data untuk testing
            $user = \App\Models\User::where('email', 'siswa@example.com')->first();
            $book = \App\Models\Book::first();
            
            if ($user && $book) {
                // Buat sample loan dengan status 'dikembalikan'
                Loan::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => now()->subDays(7),
                    'tanggal_kembali' => now(),
                    'tanggal_kembali_target' => now()->addDays(7),
                    'status' => 'dikembalikan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Buat sample loan dengan status 'dipinjam'
                Loan::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => now()->subDays(3),
                    'tanggal_kembali_target' => now()->addDays(4),
                    'status' => 'dipinjam',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        $loans = Loan::with('book', 'user')
            ->where('status', 'menunggu_pengembalian')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('returns.index', compact('loans'));
    }

    // Proses pengembalian dari halaman returns
    public function processReturn(Request $request, Loan $loan)
    {
        // Debug logging
        \Log::info('Processing return for loan ID: ' . $loan->id);
        \Log::info('Current loan status: ' . $loan->status);

        if ($loan->status != 'menunggu_pengembalian') {
            \Log::warning('Loan cannot be confirmed, current status: ' . $loan->status);
            return back()->with('error', 'Pengembalian ini tidak bisa dikonfirmasi');
        }

        try {
            // Validasi input kondisi buku
            $request->validate([
                'kondisi_buku' => 'required|in:baik,rusak',
                'catatan' => 'nullable|string|max:255'
            ]);

            // Update loan dengan kondisi buku dan status sesuai kondisi
            $loan->kondisi_buku = $request->kondisi_buku;
            $loan->catatan = $request->catatan;
            $loan->tanggal_kembali = now();
            
            // Status sesuai kondisi buku
            if ($request->kondisi_buku === 'baik') {
                $loan->status = 'selesai';
            } else {
                $loan->status = 'rusak';
            }
            
            $loan->save();
            
            \Log::info('Loan updated - kondisi: ' . $loan->kondisi_buku . ', status: ' . $loan->status);

            // Tambah stok buku
            $book = $loan->book;
            $currentStok = $book->stok;
            $book->stok += $loan->jumlah;
            $book->save();
            \Log::info('Book stock updated from ' . $currentStok . ' to ' . $book->stok);

            return redirect()->route('returns.index')->with('success', 'Buku berhasil diterima kembali! Stok buku telah ditambahkan.');
        } catch (\Exception $e) {
            \Log::error('Error in processReturn: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pengembalian: ' . $e->getMessage());
        }
    }

    // Menampilkan permintaan peminjaman yang diajukan siswa
    public function requests()
    {
        $loanRequests = Loan::with('book', 'user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('loans.requests', compact('loanRequests'));
    }

    // Menyetujui permintaan peminjaman
    public function approveRequest(Request $request, Loan $loan)
    {
        \Log::info('Approving loan request for loan ID: ' . $loan->id);
        \Log::info('Current loan status: ' . $loan->status);

        $request->validate([
            'durasi_hari' => 'required|integer|min:1|max:90'
        ]);

        if ($loan->status !== 'pending') {
            \Log::warning('Loan already processed, current status: ' . $loan->status);
            return back()->with('error', 'Peminjaman sudah diproses');
        }

        try {
            // Update status loan
            $durasi = (int) $request->durasi_hari;
            \Log::info('Durasi peminjaman: ' . $durasi . ' hari');
            
            $tanggalKembali = \Carbon\Carbon::parse($loan->tanggal_pinjam)->addDays($durasi);
            \Log::info('Tanggal kembali calculated: ' . $tanggalKembali);
            
            $loan->update([
                'status' => 'dipinjam',
                'tanggal_kembali_target' => $tanggalKembali
            ]);

            \Log::info('Loan updated successfully');

            // Kurangi stok buku
            $book = $loan->book;
            $currentStok = $book->stok;
            $book->decrement('stok', $loan->jumlah);
            
            \Log::info('Book stock updated from ' . $currentStok . ' to ' . ($currentStok - $loan->jumlah));

            return back()->with('success', 'Peminjaman disetujui');
        } catch (\Exception $e) {
            \Log::error('Error in approveRequest: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Menolak permintaan peminjaman
    public function rejectRequest(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman sudah diproses');
        }

        $loan->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak');
    }

    // Update alasan kerusakan/hilang dari siswa
    public function updateAlasan(Request $request, Loan $loan)
    {
        $request->validate([
            'alasan_siswa' => 'required|string|max:500'
        ]);

        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        $loan->update([
            'alasan_siswa' => $request->alasan_siswa
        ]);

        return back()->with('success', 'Alasan berhasil ditambahkan');
    }

    // Siswa mengembalikan buku
    public function kembalikanBuku(Request $request, Loan $loan)
    {
        // Cek apakah loan milik siswa yang login
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        // Cek apakah statusnya dipinjam
        if ($loan->status !== 'dipinjam') {
            return back()->with('error', 'Buku ini tidak bisa dikembalikan');
        }

        try {
            // Update status menjadi 'menunggu_pengembalian' (menunggu konfirmasi admin)
            $loan->update([
                'status' => 'menunggu_pengembalian',
                'tanggal_kembali' => now()
            ]);

            return back()->with('success', 'Buku berhasil dikembalikan. Menunggu konfirmasi dari admin.');
        } catch (\Exception $e) {
            \Log::error('Error saat mengembalikan buku: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengembalikan buku');
        }
    }
}
