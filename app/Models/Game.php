<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory; 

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

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function getCoverUrlAttribute(): string
    {
        if (! $this->cover) {
            return asset('assetsUser/img/course/1.png');  
        }
 
        return str_starts_with($this->cover, 'course/')
            ? asset('assetsUser/img/' . $this->cover)       
            : asset('storage/' . $this->cover);             
    }
}
