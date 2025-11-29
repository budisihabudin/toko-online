<?php

namespace App\Http\Controllers;

use App\Models\Model_barang;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        // Ambil semua barang dengan relasi kategori
        $barangs = Model_barang::with('kategori')->orderBy('id_barang', 'DESC')->get();

        return view('frontend.beranda.index', compact('barangs'));
    }
}
