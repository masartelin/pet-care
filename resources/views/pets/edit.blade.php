@extends('layouts.app')

@section('title', 'Edit Hewan')
@section('page-title', 'Edit Data Hewan')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('pets.update', $pet) }}" method="POST">
                @csrf
                @method('PUT')
                @include('pets._form', ['pet' => $pet])
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Perbarui
                </button>
                <a href="{{ route('pets.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

@endsection
