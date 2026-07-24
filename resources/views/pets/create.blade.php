@extends('layouts.app')

@section('title', 'Daftarkan Hewan')
@section('page-title', 'Daftarkan Hewan Baru')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('pets.store') }}" method="POST">
                @csrf
                @include('pets._form')
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <a href="{{ route('pets.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

@endsection
