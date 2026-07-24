<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Service;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('service')->latest()->paginate(10);

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $services = Service::where('status', 'aktif')->orderBy('nama_layanan')->get();

        return view('pets.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'pet_code' => 'required|string|max:20|unique:pets,pet_code',
            'nama' => 'required|string|max:100',
            'jenis_hewan' => 'required|string|max:50',
            'umur' => 'required|string|max:30',
            'status' => 'required|in:Sehat,Rawat Inap,Dalam Perawatan,Observasi',
            'no_hp_pemilik' => 'nullable|string|max:20',
            'alamat_pemilik' => 'nullable|string',
        ]);

        Pet::create($validated);

        return redirect()->route('pets.index')->with('success', 'Hewan peliharaan berhasil didaftarkan.');
    }

    public function show(Pet $pet)
    {
        $pet->load(['service', 'appointments' => fn ($q) => $q->latest()]);

        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        $services = Service::where('status', 'aktif')->orderBy('nama_layanan')->get();

        return view('pets.edit', compact('pet', 'services'));
    }

    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'pet_code' => 'required|string|max:20|unique:pets,pet_code,' . $pet->id,
            'nama' => 'required|string|max:100',
            'jenis_hewan' => 'required|string|max:50',
            'umur' => 'required|string|max:30',
            'status' => 'required|in:Sehat,Rawat Inap,Dalam Perawatan,Observasi',
            'no_hp_pemilik' => 'nullable|string|max:20',
            'alamat_pemilik' => 'nullable|string',
        ]);

        $pet->update($validated);

        return redirect()->route('pets.index')->with('success', 'Data hewan peliharaan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Data hewan peliharaan berhasil dihapus.');
    }
}
