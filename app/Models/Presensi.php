<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $fillable = [
        'user_id',
        'jadwal_apel_id',
        'tanggal_presensi',
        'jam_presensi',
        'lokasi',
        'status',
        'keterangan',
        'bukti_foto',
    ];

    protected $casts = [
        'tanggal_presensi' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwalApel()
    {
        return $this->belongsTo(JadwalApel::class);
    }
}