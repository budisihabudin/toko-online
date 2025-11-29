<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Model_kategoribarang extends Model
{
    protected $table = 'tb_kategori_barang';
    protected $primaryKey = 'id_kategori_barang';
    public $timestamps = false;

    protected $fillable = [
        'kategori_barang'
    ];

    public function barangs()
    {
        return $this->hasMany(\App\Models\ModelBarang::class, 'id_kategori_barang', 'id_kategori_barang');
    }
}
