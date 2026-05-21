<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Pet;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil total data untuk statistik dashboard
        $totalServices = Service::count();
        $totalPets = Pet::count();
        $totalAppointments = Appointment::count();

        // Mengambil 5 hewan peliharaan yang baru didaftarkan beserta jenis layanannya
        $petTerbaru = Pet::with('service')
            ->latest()
            ->take(5)
            ->get();

        // Mengirimkan data ke view dashboard pet care
        return view('dashboard', compact(
            'totalServices',
            'totalPets',
            'totalAppointments',
            'petTerbaru'
        ));
    }
}
