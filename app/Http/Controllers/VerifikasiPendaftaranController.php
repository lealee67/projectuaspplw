<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\VerifikasiPendaftaran;
use App\Models\Turnamen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VerifikasiPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::with([
            'turnamen',
            'user',
            'detailPendaftaran'
        ])->latest()->get();

        return view('verifikasi-pendaftaran.index', compact('pendaftaran'));

        $filter = request('filter', 'all');

        $query = Pendaftaran::with([
            'turnamen',
            'user',
            'detailPendaftaran',
        ]);

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $pendaftaran = $query->latest()->paginate(10)->withQueryString();

        return view('verifikasi-pendaftaran.index', compact(
            'pendaftaran',
            'filter'
        ));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with([
            'turnamen',
            'user',
            'detailPendaftaran'
        ])->findOrFail($id);

        return view('verifikasi-pendaftaran.show', compact('pendaftaran'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:terdaftar,menunggu pembayaran,ditolak',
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
                abort(403, 'Pendaftaran ini sudah diverifikasi sebelumnya.');
            }

            $turnamen = Turnamen::where('id', $pendaftaran->turnamen_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['status'] === 'ditolak') {
                $pendaftaran->status = 'ditolak';
                $pendaftaran->alasan_penolakan = $validated['alasan_penolakan'];
            } else {
                $jumlahPendaftar = $turnamen->pendaftaran()
                    ->where('status', 'terdaftar')
                    ->when($turnamen->biaya_pendaftaran > 0, function ($query) {
                        $query->whereHas('pembayaran', function ($pembayaran) {
                            $pembayaran->where('status', 'lunas');
                        });
                    })
                    ->count();

                if ($jumlahPendaftar >= $turnamen->kuota_peserta) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'status' => 'Kuota turnamen sudah penuh. Pendaftaran tidak dapat disetujui.',
                    ]);
                }

                $pendaftaran->status = $turnamen->biaya_pendaftaran <= 0
                    ? 'terdaftar'
                    : 'menunggu pembayaran';

                $pendaftaran->alasan_penolakan = null;
            }

            $pendaftaran->save();

            VerifikasiPendaftaran::create([
                'pendaftaran_id' => $pendaftaran->id,
                'turnamen_id' => $pendaftaran->turnamen_id,
                'user_id' => Auth::id(),
                'keputusan' => $pendaftaran->status,
                'catatan' => $validated['status'] === 'ditolak'
                    ? $validated['alasan_penolakan']
                    : null,
            ]);
        });

        return redirect()->route('verifikasi-pendaftaran.index')
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
