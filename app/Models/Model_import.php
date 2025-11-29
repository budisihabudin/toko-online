<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Model_import extends Model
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
}
