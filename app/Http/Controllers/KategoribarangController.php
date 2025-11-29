<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Model_kategoribarang;

class KategoribarangController extends Controller
{
    // Menampilkan semua kategori
    public function index(Request $request)
    {
        $query = Model_kategoribarang::query();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('kategori_barang', 'like', "%$search%");
        }

        // Pagination 10 data per halaman
        $kategoris = $query->orderBy('id_kategori_barang', 'asc')->paginate(10);
        $kategoris->appends($request->all()); // supaya pencarian tetap ada saat pindah halaman

        return view('backend.kategori.list_kategori', compact('kategoris'));
    }


    // Form tambah kategori
    public function create()
    {
        return view('backend.kategori.create_kategori');
    }

    // Simpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'kategori_barang' => 'required|string|max:255',
        ]);

        Model_kategoribarang::create([
            'kategori_barang' => $request->kategori_barang
        ]);

        return redirect()->route('kategoribarang.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Form edit kategori
    public function edit($id)
    {
        $kategori = Model_kategoribarang::findOrFail($id);
        return view('backend.kategori.edit_kategori', ['kategori' => $kategori]);
    }

    // Update kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_barang' => 'required|string|max:255',
        ]);

        $kategori = Model_kategoribarang::findOrFail($id);
        $kategori->update([
            'kategori_barang' => $request->kategori_barang
        ]);

        return redirect()->route('kategoribarang.index')->with('success', 'Kategori berhasil diupdate!');
    }

    // Hapus kategori
    public function destroy($id)
    {
        $kategori = Model_kategoribarang::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategoribarang.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
