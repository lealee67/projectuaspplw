<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_game', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Jika ada kolom status aktif, bisa difilter: ->where('status', 'aktif')
        $games = $query->latest()->get();

        return view('peserta.games.index', compact('games'));
    }
    public function pesertaIndex()
{
    $games = Game::where('status', 'aktif')->get();
    return view('peserta.games.index', compact('games'));
}
}
