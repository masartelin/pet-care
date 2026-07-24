@extends('layouts.app')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('services.store') }}" method="POST">
                @csrf
                @include('services._form')
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

@endsection
