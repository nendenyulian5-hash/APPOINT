<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@appoint.test',
            'password' => Hash::make('Admin12345'),
            'role' => 'admin',
        ]);

        // Tambahkan seeder pegawai DI SINI
        $this->call([
            EmployeeSeeder::class,
        ]);
    }
}

