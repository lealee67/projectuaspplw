<?php

namespace App\Http\Controllers;

use App\Models\JadwalPertandingan;
use App\Models\Turnamen;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class JadwalPertandinganController extends Controller
{
    // tampilkan seluruh jadwal pertandingan
    public function index()
    {
        $jadwal = JadwalPertandingan::with(['turnamen', 'peserta1', 'peserta2'])
        ->orderBy('tanggal_pertandingan')
        ->orderBy('jam_pertandingan')
        ->get();

        return view('panitia.jadwal-pertandingan.index', compact('jadwal'));
    }

        // menampilkan form untuk membuat jadwal pertandingan
    public function create()
    {
        $turnamen = Turnamen::all();
        $pendaftaran = Pendaftaran::all();

        return view('panitia.jadwal-pertandingan.create', compact('turnamen', 'pendaftaran'));
    }

    // menambahkan jadwal pertandingan
    public function store(Request $request)
    {
       $data = $request->validate([
            'turnamen_id' => 'required|exists:turnamen,id',
            'peserta_1_id' => 'required|exists:pendaftaran,id',
            'peserta_2_id' => 'required|different:peserta_1_id|exists:pendaftaran,id',
            'tanggal_pertandingan' => 'required|date',
            'jam_pertandingan' => 'required',
            'mode_pelaksanaan' => 'required|string|max:20',
            'lokasi' => 'nullable|string',
            'link_pertandingan' => 'nullable|url',
            'status' => 'required|string|max:20',
        ]);

        $data['user_id'] = auth()->id();

        JadwalPertandingan::create($data);

        return redirect()->route('jadwal-pertandingan.index')
        ->with('success', 'Jadwal pertandingan berhasil ditambahkan');
    }

    //nampilkan form edit jadwal pertandingan
    public function edit(string $id)
    {
        $jadwal = JadwalPertandingan::findOrFail($id);
        $turnamen = Turnamen::all();
        $pendaftaran = Pendaftaran::all();

        return view('panitia.jadwal-pertandingan.edit', compact('jadwal', 'turnamen', 'pendaftaran'));
    }

    //memperbarui jadwal pertandingan
    public function update(Request $request, string $id)
    {
        $jadwal = JadwalPertandingan::findOrFail($id);
        $data = $request->validate([
            'turnamen_id' => 'required|exists:turnamen,id',
            'peserta_1_id' => 'required|exists:pendaftaran,id',
            'peserta_2_id' => 'required|different:peserta_1_id|exists:pendaftaran,id',
            'tanggal_pertandingan' => 'required|date',
            'jam_pertandingan' => 'required',
            'mode_pelaksanaan' => 'required|string|max:20',
            'lokasi' => 'nullable|string',
            'link_pertandingan' => 'nullable|url',
            'status' => 'required|string|max:20',
        ]);

        $jadwal->update($data);

        return redirect()->route('jadwal-pertandingan.index')
        ->with('success', 'Jadwal pertandingan berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalPertandingan::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal-pertandingan.index')
        ->with('success', 'Jadwal pertandingan berhasil dihapus');
    }
}
