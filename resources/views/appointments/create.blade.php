@extends('layouts.app')

@section('title', 'Tambah Janji Temu')
@section('page-title', 'Tambah Janji Temu')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf
                @include('appointments._form')
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

@endsection
