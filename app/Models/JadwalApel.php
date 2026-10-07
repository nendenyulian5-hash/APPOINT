<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalApel extends Model
{
    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'latitude',
        'longitude',
        'radius',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function getStatusOtomatisAttribute()
    {
        $mulai = Carbon::parse(
            $this->tanggal->format('Y-m-d') . ' ' . $this->jam_mulai
        );

        $selesai = Carbon::parse(
            $this->tanggal->format('Y-m-d') . ' ' . $this->jam_selesai
        );

        $sekarang = now();

        if ($sekarang->lt($mulai)) {
            return 'Akan Datang';
        }

        if ($sekarang->lte($selesai)) {
            return 'Aktif';
        }

        return 'Selesai';
    }

    public function presensis()
    {
    return $this->hasMany(Presensi::class);
    }
}