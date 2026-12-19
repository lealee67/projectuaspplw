<?php

namespace App\Http\Controllers;

use App\Models\Turnamen;
use App\Models\HasilPertandingan;
use Illuminate\Http\Request;
use App\Models\JadwalPertandingan;
use Illuminate\Validation\ValidationException;

class HasilPertandinganController extends Controller {
    // Menampilkan seluruh hasil pertandingan
    public function index()
    {
        $hasil = HasilPertandingan::with([
            'jadwalPertandingan.peserta1',
            'jadwalPertandingan.peserta2',
            'turnamen',
            'pemenang',
        ])->latest()->get();

        return view('panitia.hasil-pertandingan.index', compact('hasil'));
    }

    // Menampilkan form untuk menambahkan hasil pertandingan
    public function create()
    {
        $jadwal = JadwalPertandingan::with([
            'turnamen',
            'peserta1',
            'peserta2',
        ])
        ->whereRaw('LOWER(status) = ?', ['selesai'])
        ->whereDoesntHave('hasilPertandingan')
        ->orderBy('tanggal_pertandingan')
        ->orderBy('jam_pertandingan')
        ->get();

        return view('panitia.hasil-pertandingan.create', compact('jadwal'));
    }

    // Menyimpan hasil pertandingan
    public function store(Request $request)
    {
        $data = $request->validate([
            'jadwal_pertandingan_id' => 'required|exists:jadwal_pertandingan,id|unique:hasil_pertandingan,jadwal_pertandingan_id',
            'skor_peserta_1' => 'required|integer|min:0',
            'skor_peserta_2' => 'required|integer|min:0',
        ]);

        if ($data['skor_peserta_1'] == $data['skor_peserta_2']) {
            throw ValidationException::withMessages([
                'skor_peserta_1' => ['Skor tidak boleh sama.'],
                'skor_peserta_2' => ['Skor tidak boleh sama.'],
            ]);
        }

        $jadwal = JadwalPertandingan::findOrFail(
            $data['jadwal_pertandingan_id']
        );

        if(strtolower($jadwal->status) !== 'selesai') {
            throw ValidationException::withMessages([
                'jadwal_pertandingan_id' => ['Pertandingan belum selesai.'],
            ]);
        }

        $pemenangId = $data['skor_peserta_1'] > $data['skor_peserta_2']
        ? $jadwal->peserta_1_id
        : $jadwal->peserta_2_id;

        HasilPertandingan::create([
            'jadwal_pertandingan_id' => $jadwal->id,
            'turnamen_id' => $jadwal->turnamen_id,
            'skor_peserta_1' => $data['skor_peserta_1'],
            'skor_peserta_2' => $data['skor_peserta_2'],
            'pemenang_pendaftaran_id' => $pemenangId,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('hasil-pertandingan.index')
            ->with('success', 'Hasil pertandingan berhasil ditambahkan.');
    }

    // Menampilkan detail hasil pertandingan
    public function show(string $id)
    {
        $hasil = HasilPertandingan::with([
            'jadwalPertandingan.peserta1',
            'jadwalPertandingan.peserta2',
            'turnamen',
            'pemenang',
        ])->findOrFail($id);

        return view('panitia.hasil-pertandingan.show', compact('hasil'));
    }

    //menampilkan form edit hasil pertandingan
    public function edit(string $id)
    {
        $hasil = HasilPertandingan::with([
            'jadwalPertandingan.peserta1',
            'jadwalPertandingan.peserta2',
        ])->findOrFail($id);

        return view('panitia.hasil-pertandingan.edit', compact('hasil'));
    }
    // Memperbarui hasil pertandingan
    public function update(Request $request, string $id)
    {
        $hasil = HasilPertandingan::findOrFail($id);

        $data = $request->validate([
            'skor_peserta_1' => 'required|integer|min:0',
            'skor_peserta_2' => 'required|integer|min:0',
        ]);

        if ($data['skor_peserta_1'] == $data['skor_peserta_2']) {
            throw ValidationException::withMessages([
                'skor_peserta_1' => ['Skor tidak boleh sama.'],
                'skor_peserta_2' => ['Skor tidak boleh sama.'],
            ]);
        }

        $jadwal = $hasil->jadwalPertandingan;

        $pemenangId = $data['skor_peserta_1'] > $data['skor_peserta_2']
            ? $jadwal->peserta_1_id
            : $jadwal->peserta_2_id;

        $hasil->update([
            'skor_peserta_1' => $data['skor_peserta_1'],
            'skor_peserta_2' => $data['skor_peserta_2'],
            'pemenang_pendaftaran_id' => $pemenangId
        ]);

        return redirect()->route('hasil-pertandingan.index')
            ->with('success', 'Hasil pertandingan berhasil diperbarui.');

    }

    // Menghapus hasil pertandingan
    public function destroy(string $id)
    {
        $hasil = HasilPertandingan::findOrFail($id);
        $hasil->delete();

        return redirect()->route('hasil-pertandingan.index')
            ->with('success', 'Hasil pertandingan berhasil dihapus.');
    }

   // Menampilkan hasil pertandingan untuk peserta
public function pesertaIndex()
{

    $query = HasilPertandingan::with([
        'jadwalPertandingan.peserta1',
        'jadwalPertandingan.peserta2',
        'jadwalPertandingan.turnamen',
        'turnamen',
        'pemenang',
    ]);

    $results = $query->latest()->paginate(6);

    return view('peserta.hasil-pertandingan.index', compact('results'));
}
}
