<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Model_barang;
use App\Models\Model_kategoribarang;

class BarangController extends Controller
{
    // List semua barang
    public function index(Request $request)
    {
        $query = Model_barang::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'like', "%$search%")
                  ->orWhereHas('kategori', function($q) use ($search) {
                      $q->where('kategori_barang', 'like', "%$search%");
                  });
        }

        // Pagination: 10 data per halaman
        $barangs = $query->orderBy('id_barang', 'desc')->paginate(10);
        $barangs->appends($request->all()); // supaya pencarian tetap ada saat pindah halaman

        return view('backend.barang.list_barang', compact('barangs'));
    }


    // Form tambah barang
    public function create()
    {
        $kategoris = Model_kategoribarang::all();
        return view('backend.barang.create_barang', compact('kategoris'));
    }

    // Simpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok_barang' => 'required|integer',
            'harga_barang' => 'required|numeric',
            'foto_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_kategori_barang' => 'required|exists:tb_kategori_barang,id_kategori_barang'
        ]);

        $data = $request->all();

        // Upload gambar jika ada
        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/barang'), $filename);
            $data['foto_barang'] = $filename;
        }

        Model_barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Form edit barang
    public function edit($id)
    {
        $barang = Model_barang::findOrFail($id);
        $kategoris = Model_kategoribarang::all();
        return view('backend.barang.edit_barang', compact('barang', 'kategoris'));
    }

    // Update barang
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok_barang' => 'required|integer',
            'harga_barang' => 'required|numeric',
            'foto_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_kategori_barang' => 'required|exists:tb_kategori_barang,id_kategori_barang'
        ]);

        $barang = Model_barang::findOrFail($id);
        $data = $request->all();

        // Upload gambar baru jika ada
        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/barang'), $filename);
            $data['foto_barang'] = $filename;

            // Hapus gambar lama jika ada
            if ($barang->foto_barang && file_exists(public_path('storage/barang/'.$barang->foto_barang))) {
                unlink(public_path('storage/barang/'.$barang->foto_barang));
            }
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
    }

    // Hapus barang
    public function destroy($id)
    {
        $barang = Model_barang::findOrFail($id);

        // Hapus gambar jika ada
        if ($barang->foto_barang && file_exists(public_path('storage/barang/'.$barang->foto_barang))) {
            unlink(public_path('storage/barang/'.$barang->foto_barang));
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
