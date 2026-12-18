<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda(Request $request)
    {
        $query = Game::with('kategori');

        if ($request->filled('q')) {
            $query->where('nama_game', 'like', '%' . $request->q . '%');
        }

        $game = $query->orderBy('nama_game')->paginate(9)->withQueryString();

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

    public function beliGame($id)
    {
        $game = Game::findOrFail($id);

        $sudahBeli = Transaksi::where('user_id', auth()->id())
            ->where('game_id', $game->id)
            ->where('status', 'berhasil')
            ->exists();

        if ($sudahBeli) {
            return back()->with('error', 'Game ini sudah kamu miliki.');
        }

        Transaksi::create([
            'user_id' => auth()->id(),
            'game_id' => $game->id,
            'total_harga' => $game->harga,
            'status' => 'berhasil',
        ]);

        return redirect()->route('user.katalog-game')
            ->with('success', 'Game berhasil dibeli dan ditambahkan ke perpustakaan!');
    }
}
