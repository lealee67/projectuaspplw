<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPertandingan extends Model
{
    protected $table = 'hasil_pertandingan';

    protected $fillable = [
        'jadwal_pertandingan_id',
        'turnamen_id',
        'skor_peserta_1',
        'skor_peserta_2',
        'pemenang_pendaftaran_id',
        'user_id',
    ];

    public function jadwalPertandingan()
    {
        return $this->belongsTo(JadwalPertandingan::class, 'jadwal_pertandingan_id');
    }

    public function turnamen()
    {
        return $this->belongsTo(Turnamen::class, 'turnamen_id');
    }

    public function pemenang()
    {
        return $this->belongsTo(Pendaftaran::class, 'pemenang_pendaftaran_id');
    }

    // Panitia yang menginput hasil
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
