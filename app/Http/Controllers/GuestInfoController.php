<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Turnamen;


class GuestInfoController extends Controller
{
    //tampilan daftar game
    public function games()
    {
        $games = Game::where('status', 'aktif')
        ->orderBy('nama_game')
        ->get();
        return view('guest.games', compact('games'));
    }

    //tampilan daftar turnamen
    public function turnamen()
    {
        $turnamen = Turnamen::with('kategoriKompetisi.game')
            ->withCount([
                'pendaftaran as pendaftaran_count' => function ($query) {
                    $query->where('status', 'terdaftar')
                        ->where(function ($q) {
                            $q->whereHas('turnamen', function ($t) {
                                $t->where('biaya_pendaftaran', '<=', 0);
                            })
                            ->orWhereHas('pembayaran', function ($p) {
                                $p->where('status', 'lunas');
                            });
                        });
                }
            ])
            ->orderByDesc('id')
            ->get();

        return view('guest.turnamen', compact('turnamen'));
    }

}
