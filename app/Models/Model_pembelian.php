<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Model_pembelian extends Model
{
    protected $table = 'tb_pembelian';
    protected $primaryKey = 'id_pembelian';
    public $timestamps = false;

    protected $fillable = [
        'id_barang',
        'id_pembeli',
        'jumlah',
        'harga_total',
        'tanggal_beli',
        'status_konfirmasi',
        'status_bayar',
        'alamat_pengiriman',
        'nama_penerima',
        'telepon_penerima',
        'jenis_pembayaran',
        'bukti_bayar',
        'tanggal_pengiriman',
        'tanggal_diterima',
        'jenis_pengiriman',
        'status_pengiriman'
    ];

    // Relasi ke barang
    public function barang()
    {
        return $this->belongsTo(\App\Models\Model_barang::class, 'id_barang', 'id_barang');
    }
}
