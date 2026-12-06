<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\KategoriKompetisi;
use App\Models\Turnamen;

class HomeController extends Controller
{
    public function index()
    {
        $games = Game::all();
        $categories = KategoriKompetisi::with('game')->get();
        $tournaments = Turnamen::with('kategoriKompetisi.game')
                        ->latest()
                        ->take(6)
                        ->get();

        return view('guest.home', compact('games', 'categories', 'tournaments'));
    }
}
