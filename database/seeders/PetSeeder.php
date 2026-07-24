<?php

namespace Database\Seeders;

use App\Models\Pet;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        $pets = [
            [
                'service_id' => 1,
                'pet_code' => 'PET-001',
                'nama' => 'Mochi',
                'jenis_hewan' => 'Kucing',
                'umur' => '2 Tahun',
                'status' => 'Sehat',
                'no_hp_pemilik' => '081234567890',
                'alamat_pemilik' => 'Jl. Melati No. 12, Jakarta',
            ],
            [
                'service_id' => 2,
                'pet_code' => 'PET-002',
                'nama' => 'Bruno',
                'jenis_hewan' => 'Anjing',
                'umur' => '3 Tahun',
                'status' => 'Sehat',
                'no_hp_pemilik' => '081298765432',
                'alamat_pemilik' => 'Jl. Mawar No. 5, Bandung',
            ],
            [
                'service_id' => 4,
                'pet_code' => 'PET-003',
                'nama' => 'Luna',
                'jenis_hewan' => 'Kucing',
                'umur' => '1 Tahun',
                'status' => 'Rawat Inap',
                'no_hp_pemilik' => '085678901234',
                'alamat_pemilik' => 'Jl. Anggrek No. 8, Surabaya',
            ],
            [
                'service_id' => 3,
                'pet_code' => 'PET-004',
                'nama' => 'Max',
                'jenis_hewan' => 'Anjing',
                'umur' => '5 Tahun',
                'status' => 'Dalam Perawatan',
                'no_hp_pemilik' => '087654321098',
                'alamat_pemilik' => 'Jl. Kenanga No. 3, Yogyakarta',
            ],
        ];

        foreach ($pets as $pet) {
            Pet::create($pet);
        }
    }
}
