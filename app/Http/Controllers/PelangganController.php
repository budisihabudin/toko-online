<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Model_barang;
use App\Models\Model_pembelian;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    // Dashboard Pelanggan
    public function index()
    {
        $user = Auth::user();

        // Ambil 5 barang terbaru beserta kategori
        $barangs = Model_barang::with('kategori')->take(5)->get();

        // Ambil jumlah item di keranjang dari session
        $jumlahKeranjang = array_sum(array_column(session()->get('keranjang', []), 'jumlah'));

        return view('backend.pelanggan.dashboard', compact('user', 'barangs', 'jumlahKeranjang'));
    }

    // Tambah ke keranjang
    public function tambahKeranjang(Request $request, $id_barang)
    {
        $barang = Model_barang::findOrFail($id_barang);
        $jumlah = $request->input('jumlah', 1);

        $keranjang = session()->get('keranjang', []);

        if(isset($keranjang[$id_barang])) {
            $keranjang[$id_barang]['jumlah'] += $jumlah;
            $keranjang[$id_barang]['subtotal'] = $keranjang[$id_barang]['jumlah'] * $barang->harga_barang;
        } else {
            $keranjang[$id_barang] = [
                'id_barang' => $barang->id_barang,
                'nama_barang' => $barang->nama_barang,
                'harga' => $barang->harga_barang,
                'jumlah' => $jumlah,
                'subtotal' => $jumlah * $barang->harga_barang
            ];
        }

        session(['keranjang' => $keranjang]);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan ke keranjang!');
    }

    // Lihat keranjang
    public function lihatKeranjang()
    {
        $keranjang = session()->get('keranjang', []);
        return view('backend.pelanggan.keranjang', compact('keranjang'));
    }

    // Hapus item per barang dari keranjang
    public function hapusKeranjang($id_barang)
    {
        $keranjang = session()->get('keranjang', []);

        if(isset($keranjang[$id_barang])){
            unset($keranjang[$id_barang]);
            session(['keranjang' => $keranjang]);
        }

        return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    // Form checkout
    public function formCheckout()
    {
        $keranjang = session()->get('keranjang', []);
        return view('backend.pelanggan.checkout', compact('keranjang'));
    }

    // Simpan checkout ke tb_pembelian
    public function simpanCheckout(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'telepon_penerima' => 'required|string|max:20',
            'alamat_pengiriman' => 'required|string|max:255',
            'jenis_pembayaran' => 'required|in:cod,transfer',
            'bukti_bayar' => 'nullable|file|mimes:jpg,png,pdf'
        ]);

        $keranjang = session()->get('keranjang', []);

        $namaFile = null;

        if($request->jenis_pembayaran === 'transfer' && $request->hasFile('bukti_bayar')){
            $file = $request->file('bukti_bayar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/bukti_bayar', $namaFile);
        }

        foreach($keranjang as $item){
            Model_pembelian::create([
                'id_barang' => $item['id_barang'],
                'id_pembeli' => auth()->id(),
                'jumlah' => $item['jumlah'],
                'harga_total' => $item['subtotal'],
                'tanggal_beli' => now()->toDateString(),
                'status_konfirmasi' => 'pending',
                'status_bayar' => $request->jenis_pembayaran === 'cod' ? 'belum dibayar' : 'sudah bayar',
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'nama_penerima' => $request->nama_penerima,
                'telepon_penerima' => $request->telepon_penerima,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'bukti_bayar' => $namaFile
            ]);
        }

        session()->forget('keranjang');

        return redirect()->route('pelanggan.dashboard')->with('success', 'Pembelian berhasil dikonfirmasi!');
    }

    // Histori pembelian
    public function historiPembelian(Request $request)
    {
        $userId = auth()->id();

        $query = Model_pembelian::with('barang')
                    ->where('id_pembeli', $userId);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('barang', function($q) use ($search) {
                $q->where('nama_barang', 'like', "%$search%");
            });
        }

        // Pagination: 10 data per halaman
        $pembelian = $query->orderBy('tanggal_beli', 'desc')->paginate(10);
        $pembelian->appends($request->all()); 
        // supaya pencarian tetap ada saat pindah halaman

        return view('backend.pelanggan.histori', compact('pembelian'));
    }

}