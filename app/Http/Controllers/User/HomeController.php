<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        $games = Game::all();

        return view('user.home', compact('games'));
    }
}