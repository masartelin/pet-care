@extends('layouts.app')

@section('title', 'Janji Temu')
@section('page-title', 'Data Janji Temu')

@section('page-action')
    <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Janji Temu
    </a>
@endsection

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>No. Antrean</th>
                            <th>Hewan</th>
                            <th>Tanggal</th>
                            <th>Keluhan</th>
                            <th>Biaya</th>
                            <th>Pembayaran</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appointment)
                            <tr>
                                <td>{{ $appointment->nomor_antrean }}</td>
                                <td>
                                    <a href="{{ route('pets.show', $appointment->pet) }}">
                                        {{ $appointment->pet->nama ?? '-' }}
                                    </a>
                                </td>
                                <td>{{ $appointment->tanggal_janji->format('d M Y') }}</td>
                                <td>{{ Str::limit($appointment->keluhan ?? '-', 40) }}</td>
                                <td>Rp {{ number_format($appointment->biaya, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $appointment->status_pembayaran === 'Lunas' ? 'success' : 'warning' }}">
                                        {{ $appointment->status_pembayaran }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus janji temu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data janji temu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $appointments->links() }}
        </div>
    </div>

@endsection
