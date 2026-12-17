<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiPendaftaran extends Model
{
    // Laravel akan menebak "verifikasi_pendaftarans"
    protected $table = 'verifikasi_pendaftaran';

    protected $fillable = [
        'pendaftaran_id',
        'turnamen_id',
        'user_id',
        'keputusan',
        'catatan',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function turnamen(): BelongsTo
    {
        return $this->belongsTo(Turnamen::class, 'turnamen_id');
    }

    // Panitia yang memverifikasi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
