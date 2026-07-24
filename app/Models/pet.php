<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $table = 'pets';

    protected $fillable = [
        'service_id',
        'pet_code',
        'nama',
        'jenis_hewan',
        'umur',
        'status',
        'no_hp_pemilik',
        'alamat_pemilik',
        'foto',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'pet_id');
    }

    public function getTotalBiayaAttribute(): float
    {
        return (float) $this->appointments()->sum('biaya');
    }
}
