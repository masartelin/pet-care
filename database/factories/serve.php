<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Nama model yang terkait dengan factory ini.
     */
    protected $model = Service::class;

    /**
     * Tentukan struktur data palsu untuk model Service.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Daftar layanan pet care yang nyata beserta perkiraan tarif dasarnya
        $layananPetCare = [
            'Grooming Sehat' => 75000,
            'Grooming Kutu & Jamur' => 120000,
            'Vaksinasi Utama' => 250000,
            'Pet Hotel / Penitipan (Per Malam)' => 50000,
            'Konsultasi Dokter Hewan' => 100000,
            'Operasi Sterilisasi' => 600000,
        ];

        // Mengambil salah satu nama layanan secara acak dari kunci array di atas
        $namaLayanan = $this->faker->unique()->randomElement(array_keys($layananPetCare));

        return [
            // Membuat kode layanan acak, misal: SRV-01
            'kode_layanan' => 'SRV-' . str_pad($this->faker->unique()->numberBetween(1, 99), 2, '0', STR_PAD_LEFT),

            'nama_layanan' => $namaLayanan,

            // Mengambil tarif dasar yang sesuai dengan nama layanan yang terpilih
            'tarif_dasar' => $layananPetCare[$namaLayanan],

            // Deskripsi singkat tentang layanan tersebut
            'deskripsi' => 'Layanan terbaik untuk kenyamanan dan kesehatan hewan peliharaan kesayangan Anda.',
        ];
    }
}
