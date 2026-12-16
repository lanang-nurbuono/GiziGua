<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class daftar_makanan extends Model
{
    protected $table = 'makanans';
    protected $fillable = [
        'kode_makanan',
        'nama_makanan',
        'warna_makanan',
        'rasa_makanan',
        'kategori_id',
        'deskripsi',
        'gambar',
    ];
}
