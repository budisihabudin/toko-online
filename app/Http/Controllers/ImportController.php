<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Model_import;
use App\Models\Model_kategoribarang;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    // Form import dan download template
    public function index()
    {
        return view('backend.barang.import.form');
    }

    // Download template import barang
    public function downloadTemplate()
    {
        $header = ['nama_barang', 'stok_barang', 'harga_barang', 'id_kategori_barang'];
        $filename = 'template_barang.csv';

        $file = fopen(storage_path($filename), 'w');
        fputcsv($file, $header);
        fclose($file);

        return response()->download(storage_path($filename))->deleteFileAfterSend(true);
    }

    // Import barang
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $path = $request->file('file')->getRealPath();
        $file = fopen($path, 'r');

        $header = fgetcsv($file); // baca header
        while (($row = fgetcsv($file)) !== false) {
            if(count($row) != count($header)) continue;

            $data = array_combine($header, $row);

            // Validasi id_kategori_barang
            $kategori = Model_kategoribarang::find($data['id_kategori_barang']);
            if(!$kategori) continue;

            // Insert data
            Model_import::create([
                'nama_barang' => $data['nama_barang'],
                'stok_barang' => $data['stok_barang'],
                'harga_barang' => $data['harga_barang'],
                'id_kategori_barang' => $data['id_kategori_barang'],
                'foto_barang' => null
            ]);
        }

        fclose($file);

        return redirect()->back()->with('success', 'Data barang berhasil diimport!');
    }

    // download template kategori barang
    public function downloadKategoriTemplate()
    {
        $header = ['id_kategori_barang', 'kategori_barang'];
        $filename = 'template_kategori_barang.csv';

        $file = fopen(storage_path($filename), 'w');
        fputcsv($file, $header);

        // Optional: tambahkan data kategori yang sudah ada
        $kategoris = \App\Models\Model_kategoribarang::all();
        foreach ($kategoris as $kategori) {
            fputcsv($file, [$kategori->id_kategori_barang, $kategori->kategori_barang]);
        }

        fclose($file);

        return response()->download(storage_path($filename))->deleteFileAfterSend(true);
    }


}
