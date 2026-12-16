<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Gizi extends Model
{
    protected $table = 'gizis';

    protected $fillable = [
        'makanan_id',
        'kalori',
        'protein',
        'lemak',
        'karbohidrat',
        'serat',
    ];

    public function makanan()
    {
        return $this->belongsTo(daftar_makanan::class, 'makanan_id');
    }
}
