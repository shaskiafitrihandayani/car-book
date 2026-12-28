<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sewa extends Model
{
    protected $table = 'table_sewa';
    protected $primaryKey = 'id_sewa';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'id_mobil',
        'nama_mobil',
        'merk',
        'gambar',
        'paket_sewa',
        'tanggal_mulai',
        'total_harga',
        'metode_pembayaran',
        'nama_pemesan',
        'no_hp',
        'status_sewa',
        'waktu_transaksi',
    ];
}