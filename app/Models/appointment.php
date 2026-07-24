<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $fillable = [
        'pet_id',
        'nomor_antrean',
        'tanggal_janji',
        'keluhan',
        'biaya',
        'status_pembayaran',
        'catatan_medis',
    ];

    protected $casts = [
        'biaya' => 'float',
        'tanggal_janji' => 'date',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public static function cekPromoDiskon(float $biaya): string
    {
        return match (true) {
            $biaya >= 1000000 => 'Diskon Platinum 15%',
            $biaya >= 500000 => 'Diskon Gold 10%',
            $biaya >= 250000 => 'Diskon Silver 5%',
            default => 'Tarif Normal',
        };
    }
}
