<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGame = Game::count();
        $totalKategori = Kategori::count();
        $totalPlayer = User::count();
        $totalTransaksi = Transaksi::where('status', 'berhasil')->count();

        return view('admin.dashboard', compact(
            'totalGame',
            'totalKategori',
            'totalPlayer',
            'totalTransaksi'
        ));
    }
}
