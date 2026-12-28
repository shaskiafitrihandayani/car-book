<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMobil extends Model
{
    protected $table = 'table_user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'email',
    ];
}