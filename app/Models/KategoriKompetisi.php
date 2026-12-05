<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKompetisi extends Model
{
    protected $table = 'kategori_kompetisi';

    protected $fillable = [
        'game_id',
        'nama_kategori',
        'tipe_peserta',
        'minimal_anggota',
        'maksimal_anggota',
        'status',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    // BARU: dipakai untuk proteksi hapus / ubah (aturan bisnis no. 8)
    public function turnamen(): HasMany
    {
        return $this->hasMany(Turnamen::class, 'kategori_kompetisi_id');
    }
}
