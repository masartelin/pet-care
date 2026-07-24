@extends('layouts.app')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')
                @include('services._form', ['service' => $service])
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Perbarui
                </button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

@endsection
