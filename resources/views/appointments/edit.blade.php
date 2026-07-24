@extends('layouts.app')

@section('title', 'Edit Janji Temu')
@section('page-title', 'Edit Janji Temu')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('appointments.update', $appointment) }}" method="POST">
                @csrf
                @method('PUT')
                @include('appointments._form', ['appointment' => $appointment])
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Perbarui
                </button>
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

@endsection
