<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'tarif_dasar',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'tarif_dasar' => 'float',
    ];

    public function pets()
    {
        return $this->hasMany(Pet::class, 'service_id');
    }
}
