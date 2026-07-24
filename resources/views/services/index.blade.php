@extends('layouts.app')

@section('title', 'Layanan')
@section('page-title', 'Data Layanan')

@section('page-action')
    <a href="{{ route('services.create') }}" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Layanan
    </a>
@endsection

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Layanan</th>
                            <th>Tarif Dasar</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td>{{ $service->kode_layanan }}</td>
                                <td>{{ $service->nama_layanan }}</td>
                                <td>Rp {{ number_format($service->tarif_dasar, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $service->status === 'aktif' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($service->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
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
                                <td colspan="5" class="text-center text-muted">Belum ada data layanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $services->links() }}
        </div>
    </div>

@endsection
