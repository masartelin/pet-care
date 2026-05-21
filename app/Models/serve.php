<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    // Nama tabel di database (jamak dari appointment)
    protected $table = 'appointments';

    protected $fillable = [
        'pet_id',
        'nomor_antrean',  // Pengganti kode_mk
        'tanggal_janji',  // Tanggal kedatangan
        'keluhan',        // Catatan kondisi awal hewan
        'biaya',          // Pengganti nilai_angka
        'status_pembayaran', // Contoh: Lunas, Belum Lunas
        'catatan_medis',  // Hasil pemeriksaan dokter hewan
    ];

    protected $casts = [
        'biaya' => 'float', // Memastikan biaya dibaca sebagai angka desimal/float
        'tanggal_janji' => 'date', // Memastikan tanggal otomatis jadi objek Carbon/Date
    ];

    // ===== RELASI =====

    /**
     * Janji Temu ini MILIK satu Hewan Peliharaan (Pet)
     * Relasi: belongsTo
     * Akses: $appointment->pet->nama
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    // ===== HELPER: Menentukan tipe loyalty / diskon berdasarkan biaya =====
    /**
     * Contoh helper untuk mengelompokkan kategori pelanggan berdasarkan total transaksi
     */
    public static function dapatkanKategoriDiskon(float $biaya): string
    {
        return match (true) {
            $biaya >= 1000000 => 'Diskon VIP 15%',
            $biaya >= 500000  => 'Diskon Member 10%',
            $biaya >= 250000  => 'Diskon Pemula 5%',
            default           => 'Harga Normal (Tidak ada diskon)',
        };
    }
}