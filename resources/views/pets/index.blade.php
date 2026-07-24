@extends('layouts.app')

@section('title', 'Hewan Peliharaan')
@section('page-title', 'Data Hewan Peliharaan')

@section('page-action')
    <a href="{{ route('pets.create') }}" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Daftarkan Hewan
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
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Umur</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pets as $pet)
                            <tr>
                                <td>{{ $pet->pet_code }}</td>
                                <td>
                                    <a href="{{ route('pets.show', $pet) }}">{{ $pet->nama }}</a>
                                </td>
                                <td>{{ $pet->jenis_hewan }}</td>
                                <td>{{ $pet->umur }}</td>
                                <td>{{ $pet->service->nama_layanan ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $pet->status === 'Sehat' ? 'success' : ($pet->status === 'Rawat Inap' ? 'danger' : 'warning') }}">
                                        {{ $pet->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pets.show', $pet) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('pets.edit', $pet) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('pets.destroy', $pet) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data hewan ini?')">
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
                                <td colspan="7" class="text-center text-muted">Belum ada data hewan peliharaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pets->links() }}
        </div>
    </div>

@endsection
