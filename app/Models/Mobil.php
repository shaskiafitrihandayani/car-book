<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'table_mobil';
    protected $primaryKey = 'id_mobil';
    public $timestamps = false;

    protected $fillable = [
        'nama_mobil',
        'merk',
        'harga_sewa',
        'gambar',
        'status',
        'transmisi',
        'kapasitas',
        'bahan_bakar',
        'jarak_tempuh',
        'kapasitas_mesin',
        'tenaga_maksimal',
        'tahun_produksi',
        'warna',
        'deskripsi',
    ];
}