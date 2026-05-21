<?php

namespace Database\Factories;

use App\Models\Pet;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    /**
     * Nama model yang terkait dengan factory ini.
     */
    protected $model = Pet::class;

    /**
     * Tentukan struktur data palsu untuk model Pet.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Pilihan jenis hewan peneman di pet care
        $daftarHewan = ['Kucing', 'Anjing', 'Kelinci', 'Hamster', 'Burung'];

        // Pilihan status kondisi hewan saat ini
        $daftarStatus = ['Sehat', 'Rawat Inap', 'Dalam Perawatan', 'Observasi'];

        return [
            // Mengambil id service/layanan secara acak, jika belum ada otomatis membuat baru
            'service_id' => Service::inRandomOrder()->first()?->id ?? Service::factory(),

            // Membuat kode unik hewan acak, misal: PET-49201
            'pet_code' => 'PET-' . $this->faker->unique()->numberBetween(10000, 99999),

            // Nama hewan (menggunakan nama depan orang agar terdengar natural seperti Milo, Luna, dsb)
            'nama' => $this->faker->firstName(),

            // Mengambil jenis hewan acak dari array di atas
            'jenis_hewan' => $this->faker->randomElement($daftarHewan),

            // Mengenerate umur acak (misal: "12 Bulan" atau "3 Tahun")
            'umur' => $this->faker->numberBetween(1, 12) . ' Bulan',

            // Mengambil status acak dari array di atas
            'status' => $this->faker->randomElement($daftarStatus),

            // Data kontak pemilik hewan
            'no_hp_pemilik' => $this->faker->phoneNumber(),
            'alamat_pemilik' => $this->faker->address(),

            // Foto hewan acak menggunakan placeholder gambar anjing/kucing gratisan
            'foto' => 'https://placedog.net/500/500?random=' . rand(1, 100),
        ];
    }
}
