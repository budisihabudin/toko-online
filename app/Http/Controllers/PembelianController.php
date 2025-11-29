<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Model_pembelian;
use App\Models\Model_barang;
use Carbon\Carbon;

class PembelianController extends Controller
{


    public function index(Request $request)
    {
        $keyword = $request->keyword;

        // Ambil tanggal hari ini jam 00:00
        $today = Carbon::today();

        // Cancel semua pembelian pending yang tanggal beli < hari ini
        $expiredPembelians = Model_pembelian::where('status_konfirmasi', 'pending')
            ->whereDate('tanggal_beli', '<', $today)
            ->get();

        foreach ($expiredPembelians as $p) {
            $p->status_konfirmasi = 'cancel';
            $p->save();
        }

        $pembelians = Model_pembelian::with('barang')
            ->where('status_konfirmasi', 'pending')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_penerima', 'ILIKE', "%$keyword%")
                      ->orWhere('jumlah', 'ILIKE', "%$keyword%")
                      ->orWhere('harga_total', 'ILIKE', "%$keyword%")
                      ->orWhereHas('barang', function ($b) use ($keyword) {
                          $b->where('nama_barang', 'ILIKE', "%$keyword%");
                      });
                });
            })
            ->orderBy('id_pembelian', 'DESC')
            ->paginate(10);

        $pembelians->appends(['keyword' => $keyword]);

        return view('backend.pembelian.barang.list_pembelian', compact('pembelians', 'keyword'));
    }

    // multi konfirmasi
    public function multiKonfirmasi(Request $request)
    {
        $ids = $request->pembelian_ids;

        if (!$ids) {
            return redirect()->back()->with('error', 'Tidak ada pembelian yang dipilih!');
        }

        $pembelians = Model_pembelian::whereIn('id_pembelian', $ids)->get();

        foreach ($pembelians as $pembelian) {

            $pembelian->status_konfirmasi = 'sudah dikonfirmasi';
            $pembelian->status_bayar = 'sudah dibayar';
            $pembelian->save();

            $barang = $pembelian->barang;

            if ($barang) {
                $barang->stok_barang -= $pembelian->jumlah;

                if ($barang->stok_barang < 0) {
                    $barang->stok_barang = 0;
                }

                $barang->save();
            }
        }

        return redirect()->route('pembelian.index')
                         ->with('success', 'Pembelian terpilih berhasil dikonfirmasi!');
    }

    // histori konfir
    public function historiKonfirmasi(Request $request)
    {
        $keyword = $request->keyword;

        $pembelians = Model_pembelian::with('barang')
            ->where('status_konfirmasi', 'sudah dikonfirmasi')

            ->when($keyword, function ($query) use ($keyword) {

                $query->where(function ($q) use ($keyword) {

                    $q->where('id_pembelian', 'ILIKE', "%$keyword%")
                      ->orWhere('jumlah', 'ILIKE', "%$keyword%")
                      ->orWhere('harga_total', 'ILIKE', "%$keyword%")
                      ->orWhere('tanggal_beli', 'ILIKE', "%$keyword%")
                      ->orWhere('nama_penerima', 'ILIKE', "%$keyword%")
                      ->orWhere('jenis_pembayaran', 'ILIKE', "%$keyword%")

                      
                      ->orWhereHas('barang', function ($b) use ($keyword) {
                            $b->where('id_barang', 'ILIKE', "%$keyword%")
                              ->orWhere('nama_barang', 'ILIKE', "%$keyword%")
                              ->orWhere('harga_barang', 'ILIKE', "%$keyword%")
                              ->orWhere('stok_barang', 'ILIKE', "%$keyword%");
                      });
                });
            })

            ->orderBy('id_pembelian', 'DESC')
            ->paginate(10);

        $pembelians->appends(['keyword' => $keyword]);

        return view('backend.pembelian.barang.histori_konfirmasi', compact('pembelians', 'keyword'));
    }

    // histori cancel
    public function historiCancel(Request $request)
    {
        $keyword = $request->keyword;
        $pembelians = Model_pembelian::with('barang')
            ->where('status_konfirmasi', 'cancel')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_penerima', 'ILIKE', "%$keyword%")
                      ->orWhere('jumlah', 'ILIKE', "%$keyword%")
                      ->orWhere('harga_total', 'ILIKE', "%$keyword%")
                      ->orWhereHas('barang', function ($b) use ($keyword) {
                          $b->where('nama_barang', 'ILIKE', "%$keyword%");
                      });
                });
            })
            ->orderBy('id_pembelian', 'DESC')
            ->paginate(10);

        $pembelians->appends(['keyword' => $keyword]);

        return view('backend.pembelian.barang.histori_cancel', compact('pembelians', 'keyword'));
    }




}
