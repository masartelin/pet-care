@extends('layouts.app')

@section('title', 'Detail Hewan')
@section('page-title', 'Detail Hewan: ' . $pet->nama)

@section('page-action')
    <a href="{{ route('pets.edit', $pet) }}" class="btn btn-sm btn-warning shadow-sm">
        <i class="fas fa-edit fa-sm"></i> Edit
    </a>
    <a href="{{ route('appointments.create') }}?pet_id={{ $pet->id }}" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-calendar-plus fa-sm"></i> Buat Janji Temu
    </a>
@endsection

@section('content')

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Hewan</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Kode</th>
                            <td>{{ $pet->pet_code }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $pet->nama }}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>{{ $pet->jenis_hewan }}</td>
                        </tr>
                        <tr>
                            <th>Umur</th>
                            <td>{{ $pet->umur }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge badge-{{ $pet->status === 'Sehat' ? 'success' : ($pet->status === 'Rawat Inap' ? 'danger' : 'warning') }}">
                                    {{ $pet->status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Layanan</th>
                            <td>{{ $pet->service->nama_layanan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>No. HP Pemilik</th>
                            <td>{{ $pet->no_hp_pemilik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat Pemilik</th>
                            <td>{{ $pet->alamat_pemilik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Total Biaya Perawatan</th>
                            <td><strong>Rp {{ number_format($pet->total_biaya, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Janji Temu</h6>
                </div>
                <div class="card-body">
                    @forelse($pet->appointments as $appointment)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $appointment->nomor_antrean }}</strong>
                                <span class="text-muted">{{ $appointment->tanggal_janji->format('d M Y') }}</span>
                            </div>
                            <p class="mb-1 text-muted small">{{ $appointment->keluhan ?? 'Tidak ada keluhan' }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp {{ number_format($appointment->biaya, 0, ',', '.') }}</span>
                                <span class="badge badge-{{ $appointment->status_pembayaran === 'Lunas' ? 'success' : 'warning' }}">
                                    {{ $appointment->status_pembayaran }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center mb-0">Belum ada riwayat janji temu.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

@endsection
