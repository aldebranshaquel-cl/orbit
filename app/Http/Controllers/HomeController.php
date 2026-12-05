<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Transaksi;

class HomeController extends Controller
{
    public function beranda()
    {
        $game = Game::with('kategori')->latest()->get();

        return view('user.home', compact('game'));
    }

    public function katalogGame()
    {
        $transaksi = Transaksi::with('game')
            ->where('user_id', auth()->id())
            ->where('status', 'berhasil')
            ->latest()->get();

        return view('user.game.katalog', compact('transaksi'));
    }

    public function detailGame($id)
    {
        $game = Game::with('kategori')->findOrFail($id);

        return view('user.game.detail', compact('game'));
    }
}
