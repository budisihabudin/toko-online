<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Model_barang extends Model
{
    protected $table = 'tb_barang';
    protected $primaryKey = 'id_barang';
    public $timestamps = false;

    protected $fillable = [
        'nama_barang',
        'stok_barang',
        'harga_barang',
        'id_kategori_barang',
        'foto_barang'
    ];

    // Relasi ke kategori
    public function kategori()
    {
        // fk id_kategori_barang, pk id_kategori_barang
        return $this->belongsTo(\App\Models\Model_kategoribarang::class, 'id_kategori_barang', 'id_kategori_barang');
    }
}
