<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
{
    $tools = Tool::withCount([
        'peminjaman as dipinjam_count' => function ($query) {
            $query->where('status', 'dipinjam');
        }
    ])->get();

    return view('tools.index', compact('tools'));
}

    public function create()
    {
        $categories = Category::all();
        return view('tools.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'kondisi'     => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $tool = Tool::create([
            'nama_alat'   => $request->nama_alat,
            'kondisi'     => $request->kondisi,
            'stok'        => $request->stok,
            'category_id' => $request->category_id,
        ]);

        ActivityHelper::log('CREATE_ALAT', "Tambah alat: {$tool->nama_alat}");

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tool = Tool::findOrFail($id);
        $categories = Category::all();

        return view('tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'kondisi'     => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $tool = Tool::findOrFail($id);

        $tool->update([
            'nama_alat'   => $request->nama_alat,
            'kondisi'     => $request->kondisi,
            'stok'        => $request->stok,
            'category_id' => $request->category_id,
        ]);

        ActivityHelper::log('UPDATE_ALAT', "Edit alat: {$tool->nama_alat}");

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil diperbarui');
    }

    public function destroy($id)
    {
        $tool = Tool::findOrFail($id);
        $nama_alat = $tool->nama_alat;

        $tool->delete();

        ActivityHelper::log('DELETE_ALAT', "Hapus alat: {$nama_alat}");

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil dihapus');
    }
}
