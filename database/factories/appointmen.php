<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Nama model yang terkait dengan factory ini.
     */
    protected $model = Appointment::class;

    /**
     * Tentukan struktur data palsu untuk model Appointment.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Contoh daftar keluhan hewan di klinik pet care
        $daftarKeluhan = [
            'Vaksinasi tahunan dan check-up rutin',
            'Grooming lengkap dan potong kuku',
            'Nafsu makan menurun dan lemas sejak kemarin',
            'Sterilisasi / Kebiri',
            'Gatal-gatal di area telinga dan rontok bulu',
            'Pembersihan karang gigi (scaling)'
        ];

        return [
            // Menghubungkan otomatis ke data Pet (Hewan) yang ada di database, jika kosong otomatis bikin baru
            'pet_id' => Pet::inRandomOrder()->first()?->id ?? Pet::factory(),

            // Membuat nomor antrean acak dengan format rapi, misal: ANT-005
            'nomor_antrean' => 'ANT-' . str_pad($this->faker->numberBetween(1, 100), 3, '0', STR_PAD_LEFT),

            // Tanggal acak antara satu bulan lalu sampai bulan depan
            'tanggal_janji' => $this->faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),

            // Mengambil satu keluhan secara acak dari array di atas
            'keluhan' => $this->faker->randomElement($daftarKeluhan),

            // Mengacak nominal biaya antara Rp 50.000 sampai Rp 1.500.000 (kelipatan 10.000)
            'biaya' => $this->faker->numberBetween(5, 150) * 10000,

            // Mengacak status pembayaran
            'status_pembayaran' => $this->faker->randomElement(['Lunas', 'Belum Lunas']),

            // Membuat teks resep atau catatan pemeriksaan dari dokter hewan
            'catatan_medis' => $this->faker->sentence(10),
        ];
    }
}
