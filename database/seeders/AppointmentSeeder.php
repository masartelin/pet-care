<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $appointments = [
            [
                'pet_id' => 1,
                'nomor_antrean' => 'ANT-001',
                'tanggal_janji' => '2026-07-20',
                'keluhan' => 'Pemeriksaan rutin bulanan',
                'biaya' => 150000,
                'status_pembayaran' => 'Lunas',
                'catatan_medis' => 'Kondisi sehat, berat badan normal.',
            ],
            [
                'pet_id' => 2,
                'nomor_antrean' => 'ANT-002',
                'tanggal_janji' => '2026-07-21',
                'keluhan' => 'Vaksin rabies tahunan',
                'biaya' => 250000,
                'status_pembayaran' => 'Lunas',
                'catatan_medis' => 'Vaksinasi berhasil, tidak ada reaksi.',
            ],
            [
                'pet_id' => 3,
                'nomor_antrean' => 'ANT-003',
                'tanggal_janji' => '2026-07-22',
                'keluhan' => 'Muntah dan tidak nafsu makan',
                'biaya' => 750000,
                'status_pembayaran' => 'Belum Lunas',
                'catatan_medis' => 'Diagnosis: gastritis. Rawat inap 2 hari.',
            ],
            [
                'pet_id' => 4,
                'nomor_antrean' => 'ANT-004',
                'tanggal_janji' => '2026-07-23',
                'keluhan' => 'Grooming dan perawatan bulu',
                'biaya' => 200000,
                'status_pembayaran' => 'Lunas',
                'catatan_medis' => 'Grooming selesai, bulu bersih dan rapi.',
            ],
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }
    }
}
