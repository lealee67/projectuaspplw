<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use App\Models\Turnamen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    public function create($pendaftaran)
    {
        $pendaftaran = Pendaftaran::with('turnamen', 'pembayaran')
            ->where('user_id', Auth::id())
            ->findOrFail($pendaftaran);

        if ($pendaftaran->status !== 'menunggu pembayaran') {
            abort(403, 'Pendaftaran belum memasuki tahap pembayaran.');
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
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pendaftaran = Pendaftaran::where('user_id', Auth::id())
            ->findOrFail($pendaftaran);

        DB::transaction(function () use ($pendaftaran, $request) {
            $dataPendaftaran = Pendaftaran::where('id', $pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPendaftaran->status !== 'menunggu pembayaran') {
                abort(403, 'Pendaftaran belum memasuki tahap pembayaran.');
            }

            if ($dataPendaftaran->pembayaran()->exists()) {
                abort(403, 'Pembayaran sudah pernah dilakukan.');
            }

            $turnamen = Turnamen::where('id', $dataPendaftaran->turnamen_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($turnamen->biaya_pendaftaran <= 0) {
                abort(403, 'Turnamen ini tidak memerlukan pembayaran.');
            }

            // ce k kuota sebelum pembayaran disimpan
            $jumlahPendaftar = $turnamen->pendaftaran()
                ->where('status', 'terdaftar')
                ->whereHas('pembayaran', function ($query) {
                    $query->where('status', 'lunas');
                })
                ->count();

            if ($jumlahPendaftar >= $turnamen->kuota_peserta) {
                throw ValidationException::withMessages([
                    'bukti_pembayaran' => 'Maaf, kuota turnamen sudah penuh. Pembayaran tidak dapat diproses.',
                ]);
            }

            // simpan bukti pembayaran
            $file = $request->file('bukti_pembayaran');

            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $path = $fileName;

            $supabaseUrl = rtrim(config('services.supabase.url'), '/');
            $bucket = config('services.supabase.bucket');
            $secretKey = config('services.supabase.secret_key');

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
                'apikey' => $secretKey,
                'Content-Type' => $file->getMimeType(),
                'x-upsert' => 'false',
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $file->getMimeType()
            )->post(
                "{$supabaseUrl}/storage/v1/object/{$bucket}/{$path}"
            );

            if (!$response->successful()) {
                throw new \Exception('Gagal upload bukti pembayaran: ' . $response->body());
            }

            Pembayaran::create([
                'pendaftaran_id' => $dataPendaftaran->id,
                'jumlah_bayar' => $turnamen->biaya_pendaftaran,
                'bukti_pembayaran' => $path,
                'status' => 'lunas',
            ]);

            // peserta langsung terdaftar setelah pembayaran dikirim
            $dataPendaftaran->update([
                'status' => 'terdaftar',
            ]);
        });

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pembayaran berhasil dikirim!');
    }
}
