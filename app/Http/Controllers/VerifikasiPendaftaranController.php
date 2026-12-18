<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\VerifikasiPendaftaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'alasan_penolakan' => 'required_if:status,ditolak|nullable|string|max:500',
        ], [
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' => 'Alasan penolakan tidak boleh lebih dari 500 karakter.',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $pendaftaran = Pendaftaran::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pendaftaran->status !== 'menunggu') {
                throw new \Exception('Pendaftaran ini sudah diverifikasi sebelumnya.');
            }

        $pendaftaran->status = $validated['status'];

            if ($validated['status'] === 'ditolak') {
                $pendaftaran->alasan_penolakan = $validated['alasan_penolakan'];
            } else {
                $pendaftaran->alasan_penolakan = null;
            }

            $pendaftaran->save();

            VerifikasiPendaftaran::create([
                'pendaftaran_id' => $pendaftaran->id,
                'turnamen_id' => $pendaftaran->turnamen_id,
                'user_id' => Auth::id(),
                'keputusan' => $validated['status'],
                'catatan' => $validated['status'] === 'ditolak'
                    ? $validated['alasan_penolakan']
                    : null,
            ]);
        });

        return redirect()->route('verifikasi-pendaftaran.index')->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
