<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    /** @use HasFactory<\Database\Factories\MahasiswaFactory> */
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'prodi_id',
        'nim',<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    /** @use HasFactory<\Database\Factories\PetFactory> */
    use HasFactory;

    // Nama tabel di database (jamak dari pet)
    protected $table = 'pets';

    protected $fillable = [
        'service_id',
        'pet_code', // Pengganti NIM
        'nama',
        'jenis_hewan', // Contoh: Kucing, Anjing, Kelinci
        'umur',        // Pengganti Angkatan (bisa dalam bulan/tahun)
        'status',      // Contoh: Rawat Inap, Sehat, Dalam Perawatan
        'no_hp_pemilik', // Pengganti no_hp
        'alamat_pemilik', // Pengganti alamat
        'foto',
    ];

    // ===== RELASI =====

    /**
     * Hewan mengambil satu Layanan Utama
     * Relasi: belongsTo
     * Akses: $pet->service->nama_layanan
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Satu Hewan memiliki BANYAK Janji Temu / Riwayat Perawatan
     * Relasi: hasMany
     * Akses: $pet->appointments
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'pet_id');
    }

    // ===== HELPER METHOD (ACCESSOR) =====

    /**
     * Hitung total biaya yang sudah dikeluarkan untuk perawatan hewan ini
     * Akses: $pet->total_biaya
     */
    public function getTotalBiayaAttribute(): float
    {
        if ($this->appointments->isEmpty()) {
            return 0;
        }
        
        // Menjumlahkan kolom 'biaya' dari semua riwayat janji temu
        return $this->appointments->sum('biaya'); 
    }
}
        'nama',
        'email',
        'angkatan',
        'status',
        'no_hp',
        'alamat',
        'foto',
    ];

    // ===== RELASI =====

    /**
     * Mahasiswa MILIK satu Prodi
     * Relasi: belongsTo
     * Akses: $mahasiswa->prodi->nama_prodi
     */
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    /**
     * Satu Mahasiswa memiliki BANYAK Nilai
     * Relasi: hasMany
     * Akses: $mahasiswa->nilais
     */
    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }

    // ===== HELPER METHOD =====

    /**
     * Hitung IPK dari rata-rata nilai angka
     */
    public function getIpkAttribute(): float
    {
        if ($this->nilais->isEmpty())
            return 0;
        return round($this->nilais->avg('nilai_angka') / 25, 2); // konversi ke skala 4
    }
}
