<?php

namespace Database\Seeders;

use App\Models\PengaturanLokasi;
use Illuminate\Database\Seeder;

class PengaturanLokasiSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanLokasi::create([
            'latitude' => -6.906301,
            'longitude' => 107.619574,
            'radius' => 100,
        ]);
    }
}