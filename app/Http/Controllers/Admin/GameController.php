<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        // Ambil semua game beserta kategorinya, urut berdasarkan nama game
        $game = Game::with('kategori')
                    ->orderBy('nama_game')
                    ->get();

        return view('admin.data-game', compact('game'));
    }
}
