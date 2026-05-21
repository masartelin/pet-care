<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    // Nama tabel di database
    protected $table = 'appointments';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'pet_id',
        'nomor_antrean',     // Contoh: ANT-001
        'tanggal_janji',     // Tanggal reservasi/kedatangan
        'keluhan',           // Alasan datang (misal: "Vaksin tahunan", "Muntah-muntah")
        'biaya',             // Nominal biaya perawatan
        'status_pembayaran', // Contoh: 'Lunas', 'Belum Lunas'
        'catatan_medis',     // Catatan/resep dari dokter hewan
    ];

    // Konversi tipe data otomatis (Casting)
    protected $casts = [
        'biaya' => 'float',
        'tanggal_janji' => 'date', // Mengubah string tanggal menjadi objek Carbon agar mudah diformat
    ];

    // ===== RELASI =====

    /**
     * Setiap Janji Temu (Appointment) MILIK satu Hewan Peliharaan (Pet)
     * Relasi: belongsTo
     * Akses di Blade/Controller: $appointment->pet->nama
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    // ===== HELPER METHOD =====

    /**
     * Helper untuk menentukan tier diskon berdasarkan total biaya penanganan
     * Pengganti logika konversi nilai huruf (A, B, C) pada sistem kampus kemarin
     */
    public static function cekPromoDiskon(float $biaya): string
    {
        return match (true) {
            $biaya >= 1000000 => 'Diskon Platinum 15%',
            $biaya >= 500000  => 'Diskon Gold 10%',
            $biaya >= 250000  => 'Diskon Silver 5%',
            default           => 'Tarif Normal',
        };
    }
}
