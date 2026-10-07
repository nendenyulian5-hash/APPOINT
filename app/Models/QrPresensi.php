<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrPresensi extends Model
{
    protected $fillable = [
        'jadwal_apel_id',
        'token',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function jadwalApel()
    {
        return $this->belongsTo(JadwalApel::class);
    }
}