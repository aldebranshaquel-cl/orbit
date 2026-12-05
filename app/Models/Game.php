<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory; // agar model dapat memakai BukuFactory

    protected $table = 'games';
    
    protected $fillable = [
        'kategori_id',
        'nama_game',
        'developer',
        'publisher',
        'tahun_rilis',
        'platform',
        'deskripsi',
        'harga',
        'cover'
    ];

    // Setiap game dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
