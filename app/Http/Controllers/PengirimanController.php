<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Model_pembelian;

class PengirimanController extends Controller
{
    // List semua pembelian yang sudah dikonfirmasi & dibayar
    public function index(Request $request)
    {
        $query = Model_pembelian::with('barang')
            ->where(function($q) use ($request) {
                $q->where('status_konfirmasi', 'sudah dikonfirmasi')
                  ->where('status_bayar', 'sudah dibayar')
                  ->whereNotIn('status_pengiriman', ['dikirim', 'diterima']);

                // Pencarian
                if ($request->filled('search')) {
                    $search = $request->search;

                    $q->where(function($q2) use ($search) {
                        $q2->where('nama_penerima', 'like', "%$search%")
                           ->orWhereHas('barang', function($q3) use ($search) {
                               $q3->where('nama_barang', 'like', "%$search%");
                           });
                    });
                }
            });

        $pembelians = $query->orderBy('id_pembelian', 'desc')->paginate(10);
        $pembelians->appends($request->all());

        return view('backend.pengiriman.list_pengiriman', compact('pembelians'));
    }

    // Tampilkan form konfirmasi pengiriman
    public function konfirmasiForm($id)
    {
        $pembelian = Model_pembelian::with('barang')->findOrFail($id);
        return view('backend.pengiriman.konfirmasi_pengiriman', compact('pembelian'));
    }

    // Simpan tanggal pengiriman dan update status pengiriman
    public function simpanPengiriman(Request $request, $id)
    {
        $request->validate([
            'tanggal_pengiriman' => 'required|date',
        ]);

        $pembelian = Model_pembelian::findOrFail($id);
        $pembelian->tanggal_pengiriman = $request->tanggal_pengiriman;
        $pembelian->status_pengiriman = 'dikirim';
        $pembelian->save();

        return redirect()->route('pengiriman.index')
            ->with('success', 'Pengiriman berhasil dikonfirmasi!');
    }

    // Tampilkan form untuk beberapa pembelian
    public function konfirmasiMulti(Request $request)
    {
        $pembelian_ids = $request->pembelian_ids;
        if(!$pembelian_ids) {
            return redirect()->route('pengiriman.index')->with('error', 'Pilih minimal satu pembelian.');
        }

        $pembelians = Model_pembelian::with('barang')
            ->whereIn('id_pembelian', $pembelian_ids)
            ->get();

        return view('backend.pengiriman.konfirmasi_multi', compact('pembelians'));
    }

    // Simpan semua pembelian ke tb_pengiriman
    public function simpanMulti(Request $request)
    {
        $request->validate([
            'tanggal_pengiriman' => 'required|date',
            'jenis_pengiriman' => 'required|string',
        ]);

        foreach($request->pembelian_ids as $id) {

            Model_pembelian::where('id_pembelian', $id)->update([
                'tanggal_pengiriman' => $request->tanggal_pengiriman,
                'status_pengiriman' => 'dikirim',
                'jenis_pengiriman' => $request->jenis_pengiriman,
            ]);
        }

        return redirect()->route('pengiriman.index')
                         ->with('success', 'Pengiriman berhasil dikonfirmasi!');
    }

    // Histori Pengiriman (dikirim & diterima)
    public function histori(Request $request)
{
    $query = Model_pembelian::with('barang')
        ->whereIn('status_pengiriman', ['dikirim', 'diterima']);

    // Pencarian berdasarkan nama_barang atau nama_penerima
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function($q) use ($search) {
            $q->where('nama_penerima', 'like', "%$search%")
              ->orWhereHas('barang', function($q2) use ($search) {
                  $q2->where('nama_barang', 'like', "%$search%");
              });
        });
    }

    // Pagination: 10 data per halaman
    $pembelians = $query->orderBy('tanggal_pengiriman', 'desc')->paginate(10);
    $pembelians->appends($request->all()); // supaya pencarian tetap ada saat pindah halaman

    return view('backend.pengiriman.histori_pengiriman', compact('pembelians'));
}


    public function konfirmasiMultiDiterima(Request $request)
    {
        $ids = $request->pembelian_ids;

        if (!$ids) {
            return back()->with('error', 'Tidak ada data yang dipilih.');
        }

        Model_pembelian::whereIn('id_pembelian', $ids)->update([
            'status_pengiriman' => 'diterima',
            'tanggal_diterima' => now(),
        ]);

        return back()->with('success', 'Status pengiriman berhasil diperbarui!');
    }

}