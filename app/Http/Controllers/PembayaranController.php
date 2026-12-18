<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;


class PembayaranController extends Controller
{
    public function create($pendaftaran)
    {
        $pendaftaran = Pendaftaran::with('turnamen', 'pembayaran')
            ->where('user_id', Auth::id())
            ->findOrFail($pendaftaran);

        if ($pendaftaran->status !== 'diterima') {
            abort(403, 'Pendaftaran belum diterima.');
        }

        if ($pendaftaran->turnamen->biaya_pendaftaran <= 0) {
            abort(403, 'Turnamen ini tidak memerlukan pembayaran.');
        }

        if ($pendaftaran->pembayaran) {
            return redirect()->route('pendaftaran.index')
                ->with('success', 'Pembayaran sudah pernah dilakukan.');
        }

        return view('pembayaran.create', compact('pendaftaran'));
    }

    public function store(Request $request, $pendaftaran)
    {
         $validated = $request->validate([
        'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $pendaftaran = Pendaftaran::with('turnamen')
        ->where('user_id', Auth::id())
        ->findOrFail($pendaftaran);

    if ($pendaftaran->status !== 'diterima') {
        abort(403, 'Pendaftaran belum diterima.');
    }

    if ($pendaftaran->turnamen->biaya_pendaftaran <= 0) {
        abort(403, 'Turnamen ini tidak memerlukan pembayaran.');
    }

    if ($pendaftaran->pembayaran()->exists()) {
        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pembayaran sudah pernah dilakukan.');
    }

    $path = $request->file('bukti_pembayaran')
        ->store('bukti-pembayaran', 'public');

    Pembayaran::create([
        'pendaftaran_id' => $pendaftaran->id,
        'jumlah_bayar' => $pendaftaran->turnamen->biaya_pendaftaran,
        'bukti_pembayaran' => $path,
        'status' => 'lunas',
    ]);

    return redirect()->route('pendaftaran.index')
        ->with('success', 'Pembayaran berhasil dikirim!');
    }
}
