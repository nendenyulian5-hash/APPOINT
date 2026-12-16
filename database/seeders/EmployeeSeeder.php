<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $pegawai = [
            [
                'name' => 'Ridho Sabili',
                'nip' => '198501012010011001',
                'nrp' => 'NPP001',
                'bidang' => 'Pembinaan',
                'email' => 'ridho@appoint.test',
            ],
            [
                'name' => 'Yelena Belova',
                'nip' => '198703152011012002',
                'nrp' => 'NPP002',
                'bidang' => 'Intelijen',
                'email' => 'yelena@appoint.test',
            ],
            [
                'name' => 'Peter Parker',
                'nip' => '199001202015031003',
                'nrp' => 'NPP003',
                'bidang' => 'Pidana Umum',
                'email' => 'peter@appoint.test',
            ],
            [
                'name' => 'Natasha Romanoff',
                'nip' => '198812102012022004',
                'nrp' => 'NPP004',
                'bidang' => 'Pidana Khusus',
                'email' => 'nat@appoint.test',
            ],
            [
                'name' => 'Clint Barton',
                'nip' => '199203052016041005',
                'nrp' => 'NPP005',
                'bidang' => 'Perdata Datun',
                'email' => 'cbarton@appoint.test',
            ],
            [
                'name' => 'Steve Rogers',
                'nip' => '199203052016041006',
                'nrp' => 'NPP006',
                'bidang' => 'Pidana Militer',
                'email' => 'steve@appoint.test',
            ],
            [
                'name' => 'Tony Stark',
                'nip' => '199203052016041007',
                'nrp' => 'NPP007',
                'bidang' => 'Pemulihan Aset',
                'email' => 'Tony@appoint.test',
            ],
            [
                'name' => 'Bruce Banner',
                'nip' => '199203052016041008',
                'nrp' => 'NPP008',
                'bidang' => 'Pengawasan',
                'email' => 'bruce@appoint.test',
            ],
            [
                'name' => 'Shangchi',
                'nip' => '199203052016041009',
                'nrp' => 'NPP009',
                'bidang' => 'Bagian Tata Usaha',
                'email' => 'shang@appoint.test',
            ],
            [
                'name' => 'awkwafina',
                'nip' => '199203052016041010',
                'nrp' => 'NPP010',
                'bidang' => 'Pembinaan',
                'email' => 'awkw@appoint.test',
            ],
        ];

        foreach ($pegawai as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    ...$data,
                    'password' => Hash::make('Pegawai12345'),
                    'role' => 'pegawai',
                ]
            );
        }
    }
}