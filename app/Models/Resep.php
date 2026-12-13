<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'reseps';

    protected $fillable = [
        'user_id',
        'nama',
        'porsi',
        'waktu_masak',
        'deskripsi',
        'langkah',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel makanans melalui tabel pivot makanan_resep
    public function foods()
    {
        return $this->belongsToMany(daftar_makanan::class, 'makanan_resep', 'resep_id', 'makanan_id')
                    ->withPivot('jumlah_gram')
                    ->withTimestamps();
    }
}
