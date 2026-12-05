<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
    // 1) Data manual
        $pc = Kategori::where('nama_kategori', 'PC')->first();
        $mobile = Kategori::where('nama_kategori', 'Mobile')->first();
        $console = Kategori::where('nama_kategori', 'Console')->first();

    Game::create([
        'kategori_id' => $pc->id,
        'nama_game' => 'Pragmata',
        'developer' => 'Capcom',
        'publisher' => 'Capcom',
        'tahun_rilis' => 2026,
        'platform' => 'PC, PlayStation 5, Xbox Series X/S, Nintendo Switch 2',
        'deskripsi' => 'Game action adventure fiksi ilmiah yang mengikuti perjalanan Hugh dan Diana di sebuah fasilitas penelitian di bulan.',
        'harga' => 0,
        'cover' => 'game/1.png',
    ]);

    Game::create([
        'kategori_id' => $console->id,
        'nama_game' => 'Grand Theft Auto VI',
        'developer' => 'Rockstar Games',
        'publisher' => 'Rockstar Games',
        'tahun_rilis' => 2026,
        'platform' => 'PlayStation 5, Xbox Series X/S',
        'deskripsi' => 'Game open world yang berlatar di negara bagian Leonida dan mengikuti kisah Jason dan Lucia.',
        'harga' => 0,
        'cover' => 'game/2.png',
    ]);

    Game::create([
        'kategori_id' => $pc->id,
        'nama_game' => 'Minecraft',
        'developer' => 'Mojang Studios',
        'publisher' => 'Mojang Studios',
        'tahun_rilis' => 2011,
        'platform' => 'PC, PlayStation, Xbox, Nintendo Switch, Mobile',
        'deskripsi' => 'Game sandbox yang memungkinkan pemain membangun, menjelajahi, dan berkreasi di dunia berbentuk blok.',
        'harga' => 0,
        'cover' => 'game/3.png',
    ]);
    
    // 2) Data dummy: 12 game acak dibuat oleh GameFactory
    Game::factory()->count(12)->create();
    }
}
