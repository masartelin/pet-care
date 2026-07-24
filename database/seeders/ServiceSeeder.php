<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'kode_layanan' => 'SRV-01',
                'nama_layanan' => 'Pemeriksaan Umum',
                'tarif_dasar' => 150000,
                'deskripsi' => 'Pemeriksaan kesehatan rutin oleh dokter hewan.',
                'status' => 'aktif',
            ],
            [
                'kode_layanan' => 'SRV-02',
                'nama_layanan' => 'Vaksinasi',
                'tarif_dasar' => 250000,
                'deskripsi' => 'Vaksinasi lengkap untuk kucing dan anjing.',
                'status' => 'aktif',
            ],
            [
                'kode_layanan' => 'SRV-03',
                'nama_layanan' => 'Grooming',
                'tarif_dasar' => 200000,
                'deskripsi' => 'Perawatan bulu, mandi, dan potong kuku.',
                'status' => 'aktif',
            ],
            [
                'kode_layanan' => 'SRV-04',
                'nama_layanan' => 'Rawat Inap',
                'tarif_dasar' => 500000,
                'deskripsi' => 'Perawatan intensif dengan menginap di klinik.',
                'status' => 'aktif',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
