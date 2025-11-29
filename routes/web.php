<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KonfirmasiController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\KategoribarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\BerandaController;


// Redirect ke login
// Route::get('/', fn() => redirect()->route('login'));
Route::get('/', fn() => redirect()->route('beranda'));

Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

// Login Register logout
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// pelanggan
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.dashboard');
    // Tambah ke keranjang
    Route::post('/keranjang/tambah/{id_barang}', [PelangganController::class, 'tambahKeranjang'])->name('keranjang.tambah');
    // Lihat keranjang
    Route::get('/keranjang', [PelangganController::class, 'lihatKeranjang'])->name('keranjang.lihat');
    Route::delete('/keranjang/hapus/{id_barang}', [PelangganController::class, 'hapusKeranjang'])->name('keranjang.hapus');
    // Form checkout
    Route::get('/checkout', [PelangganController::class, 'formCheckout'])->name('checkout.form');
    Route::post('/checkout/simpan', [PelangganController::class, 'simpanCheckout'])->name('checkout.simpan');
    Route::get('/pelanggan/histori', [PelangganController::class, 'historiPembelian'])->name('pelanggan.histori');

});

// cs layer 1
Route::middleware(['auth', 'role:cs1'])->group(function () {

    Route::post('pembelian/multi-konfirmasi',
        [PembelianController::class, 'multiKonfirmasi'])->name('pembelian.multiKonfirmasi');

    Route::resource('pembelian', PembelianController::class)->except(['show']);
    Route::get('/pembelian/histori', [PembelianController::class, 'historiKonfirmasi'])->name('pembelian.histori');
    Route::get('pembelian/histori-cancel', [PembelianController::class, 'historiCancel'])->name('pembelian.historiCancel');

});



// cs layer 2
Route::middleware(['auth', 'role:cs2'])->group(function () {
    Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman.index');
    Route::get('/pengiriman/konfirmasi/{id}', [PengirimanController::class, 'konfirmasiForm'])->name('pengiriman.konfirmasiForm');
    Route::post('/pengiriman/simpan/{id}', [PengirimanController::class, 'simpanPengiriman'])->name('pengiriman.simpanPengiriman');
    Route::post('/pengiriman/konfirmasi-multi', [PengirimanController::class, 'konfirmasiMulti'])->name('pengiriman.konfirmasiMulti');
    Route::post('/pengiriman/simpan-multi', [PengirimanController::class, 'simpanMulti'])->name('pengiriman.simpanMulti');
    Route::post('/pengiriman/konfirmasi-multi-diterima', [PengirimanController::class, 'konfirmasiMultiDiterima'])->name('pengiriman.konfirmasiMultiDiterima');
    Route::get('/pengiriman/histori', [PengirimanController::class, 'histori'])->name('pengiriman.histori');

});


// admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Kategori & Barang
    Route::resource('kategoribarang', KategoribarangController::class)->except(['show']);
    Route::resource('barang', BarangController::class)->except(['show']);

    // iport dan download excel barang
    Route::get('/import', [ImportController::class, 'index'])->name('import.index');
    Route::get('/import/download', [ImportController::class, 'downloadTemplate'])->name('import.download');
    Route::post('/import/store', [ImportController::class, 'import'])->name('import.store');
    // import kategori barang
    Route::get('/import/download-kategori', [ImportController::class, 'downloadKategoriTemplate'])
    ->name('import.downloadKategori');

    // manajemen akun user
    Route::prefix('admin/akun')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/create', [AdminController::class, 'createakun'])->name('createakun');
        Route::post('/store', [AdminController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('editakun');
        Route::put('/update/{id}', [AdminController::class, 'update'])->name('updateakun');
        Route::delete('/delete/{id}', [AdminController::class, 'destroyakun'])->name('destroyakun');
    });
});

// jika akses sembarang. redirek ke 404
Route::fallback(function () {
    abort(404);
});
