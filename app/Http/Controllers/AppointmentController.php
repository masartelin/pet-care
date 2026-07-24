<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('pet.service')->latest()->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $pets = Pet::with('service')->orderBy('nama')->get();

        return view('appointments.create', compact('pets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'nomor_antrean' => 'required|string|max:20|unique:appointments,nomor_antrean',
            'tanggal_janji' => 'required|date',
            'keluhan' => 'nullable|string',
            'biaya' => 'required|numeric|min:0',
            'status_pembayaran' => 'required|in:Lunas,Belum Lunas',
            'catatan_medis' => 'nullable|string',
        ]);

        Appointment::create($validated);

        return redirect()->route('appointments.index')->with('success', 'Janji temu berhasil ditambahkan.');
    }

    public function edit(Appointment $appointment)
    {
        $pets = Pet::with('service')->orderBy('nama')->get();

        return view('appointments.edit', compact('appointment', 'pets'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'nomor_antrean' => 'required|string|max:20|unique:appointments,nomor_antrean,' . $appointment->id,
            'tanggal_janji' => 'required|date',
            'keluhan' => 'nullable|string',
            'biaya' => 'required|numeric|min:0',
            'status_pembayaran' => 'required|in:Lunas,Belum Lunas',
            'catatan_medis' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return redirect()->route('appointments.index')->with('success', 'Janji temu berhasil diperbarui.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Janji temu berhasil dihapus.');
    }
}
