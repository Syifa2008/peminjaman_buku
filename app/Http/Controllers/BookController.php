<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $booksQuery = Book::with('category')->withCount([
            'peminjaman as dipinjam_count' => function ($query) {
                $query->where('status', 'dipinjam');
            }
        ]);
        
        // Jika ada search parameter
        if ($search) {
            $booksQuery->where(function($query) use ($search) {
                $query->where('judul', 'LIKE', '%' . $search . '%')
                      ->orWhere('penulis', 'LIKE', '%' . $search . '%')
                      ->orWhere('penerbit', 'LIKE', '%' . $search . '%')
                      ->orWhere('kode_buku', 'LIKE', '%' . $search . '%');
            });
        }
        
        $books = $booksQuery->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'   => 'required|string|max:255|unique:books,kode_buku',
            'judul'       => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'    => 'required|string|max:255',
            'tahun_terbit'=> 'required|integer|min:1900|max:' . date('Y'),
            'stok'        => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $book = Book::create([
            'kode_buku'   => $request->kode_buku,
            'judul'       => $request->judul,
            'penulis'      => $request->penulis,
            'penerbit'    => $request->penerbit,
            'tahun_terbit'=> $request->tahun_terbit,
            'stok'        => $request->stok,
            'category_id' => $request->category_id,
        ]);

        ActivityHelper::log('CREATE_BUKU', "Tambah buku: {$book->judul}");

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_buku'   => 'required|string|max:255|unique:books,kode_buku,' . $id,
            'judul'       => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'    => 'required|string|max:255',
            'tahun_terbit'=> 'required|integer|min:1900|max:' . date('Y'),
            'stok'        => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $book = Book::findOrFail($id);

        $book->update([
            'kode_buku'   => $request->kode_buku,
            'judul'       => $request->judul,
            'penulis'      => $request->penulis,
            'penerbit'    => $request->penerbit,
            'tahun_terbit'=> $request->tahun_terbit,
            'stok'        => $request->stok,
            'category_id' => $request->category_id,
        ]);

        ActivityHelper::log('UPDATE_BUKU', "Edit buku: {$book->judul}");

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $judul = $book->judul;

        $book->delete();

        ActivityHelper::log('DELETE_BUKU', "Hapus buku: {$judul}");

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}
