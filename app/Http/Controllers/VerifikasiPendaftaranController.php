<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class VerifikasiPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::with(['turnamen', 'user', 'detailPendaftaran'])->latest()->get();

        return view('verifikasi-pendaftaran.index', compact('pendaftaran'));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['turnamen', 'user', 'detailPendaftaran'])->findOrFail($id);

        return view('verifikasi-pendaftaran.show', compact('pendaftaran'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'alasan_penolakan' => 'required_if:status,ditolak|nullable|string|max:500',
        ], [
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' => 'Alasan penolakan tidak boleh lebih dari 500 karakter.',
        ]);

        $pendaftaran->status = $validated['status'];

        if ($validated['status'] === 'ditolak') {
            $pendaftaran->alasan_penolakan = $validated['alasan_penolakan'];
        } else {
            $pendaftaran->alasan_penolakan = null;
        }

        $pendaftaran->save();

        return redirect()->route('verifikasi-pendaftaran.index')->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
