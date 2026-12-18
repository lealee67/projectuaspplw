<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\KategoriKompetisi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KategoriKompetisiController extends Controller
{
    // daftar kategori kompetisi
    public function index()
    {
        $kategori = KategoriKompetisi::with('game')
            ->withCount('turnamen')
            ->get();

        return view('panitia.kategori-kompetisi.index', compact('kategori'));
    }

    // form tambah kategori
    public function create()
    {
        $games = Game::all();

        return view('panitia.kategori-kompetisi.create', compact('games'));
    }

    // simpan kategori kompetisi
    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        KategoriKompetisi::create($validated);

        return redirect()
            ->route('kategori-kompetisi.index')
            ->with('success', 'Kategori kompetisi berhasil ditambahkan.');
    }

    // BARU: form edit
    public function edit($id)
    {
        $kategori = KategoriKompetisi::withCount('turnamen')->findOrFail($id);
        $games = Game::all();

        return view('panitia.kategori-kompetisi.edit', compact('kategori', 'games'));
    }

    // BARU: update kategori
    public function update(Request $request, $id)
    {
        $kategori = KategoriKompetisi::findOrFail($id);
        $validated = $this->validasi($request);

        // Kategori yang sudah dipakai turnamen: game dan tipe peserta dikunci,
        // karena mengubahnya merusak data pendaftaran yang sudah ada
        if ($kategori->turnamen()->exists()) {
            $berubah = (int) $validated['game_id'] !== $kategori->game_id
                || $validated['tipe_peserta'] !== $kategori->tipe_peserta;

            if ($berubah) {
                throw ValidationException::withMessages([
                    'game_id' => 'Game dan tipe peserta tidak dapat diubah karena kategori ini sudah dipakai oleh turnamen.',
                ]);
            }
        }

        $kategori->update($validated);

        return redirect()
            ->route('kategori-kompetisi.index')
            ->with('success', 'Kategori kompetisi berhasil diperbarui.');
    }

    // BARU: hapus kategori (dengan proteksi master)
    public function destroy($id)
    {
        $kategori = KategoriKompetisi::findOrFail($id);

        $jumlahTurnamen = $kategori->turnamen()->count();
        if ($jumlahTurnamen > 0) {
            return redirect()->route('kategori-kompetisi.index')->with(
                'error',
                "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena sudah dipakai oleh {$jumlahTurnamen} turnamen."
            );
        }

        try {
            $kategori->delete();
        } catch (QueryException $e) {
            return redirect()->route('kategori-kompetisi.index')->with(
                'error',
                'Kategori tidak dapat dihapus karena masih terhubung dengan data lain.'
            );
        }

        return redirect()
            ->route('kategori-kompetisi.index')
            ->with('success', 'Kategori kompetisi berhasil dihapus.');
    }

    /** Validasi yang dipakai bersama oleh store() dan update() */
    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'game_id'          => 'required|exists:games,id',
            'nama_kategori'    => 'required|string|max:100',
            'tipe_peserta'     => 'required|in:Individu,Tim',
            'minimal_anggota'  => 'required|integer|min:1',
            'maksimal_anggota' => 'required|integer|gte:minimal_anggota',
            'status'           => 'required|in:Aktif,Nonaktif',
        ], [
            'maksimal_anggota.gte' => 'Maksimal anggota tidak boleh lebih kecil dari minimal anggota.',
        ]);

        // Aturan bisnis: pendaftaran individu hanya punya 1 anggota
        if ($validated['tipe_peserta'] === 'Individu'
            && ((int) $validated['minimal_anggota'] !== 1 || (int) $validated['maksimal_anggota'] !== 1)) {
            throw ValidationException::withMessages([
                'maksimal_anggota' => 'Tipe Individu harus memiliki minimal dan maksimal anggota = 1.',
            ]);
        }

        return $validated;
    }
    public function pesertaIndex(Request $request)
{
    $games = \App\Models\Game::where('status', 'aktif')->get();

    $query = KategoriKompetisi::with('game');

    if ($request->filled('game_id')) {
        $query->where('game_id', $request->game_id);
    }

    if ($request->filled('search')) {
        $query->where('nama_kategori', 'like', '%' . $request->search . '%');
    }

    $categories = $query->latest()->get();

    return view('peserta.kategori.index', compact('categories', 'games'));
}
}
