@extends('libros.layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center rounded-top-4">
                    <h3 class="mb-0">Detalle del Libro</h3>
                    <a href="{{ route('libros.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">{{ $libro->titulo }}</h4>
                    <p class="mb-2"><strong>Autor:</strong> {{ $libro->autor }}</p>
                    <p class="mb-2"><strong>Año:</strong> {{ $libro->anio }}</p>
                    <p class="mb-2"><strong>Editorial:</strong> {{ $libro->editorial ?? 'No especificada' }}</p>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('libros.index') }}" class="btn btn-outline-secondary custom-btn">
                        <i class="bi bi-list"></i> Volver a la lista
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos personalizados -->
<style>
    .custom-btn {
        transition: all 0.3s ease;
        border-radius: 8px;
    }
    .custom-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .card {
        border-radius: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: scale(1.01);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
    .card-header {
        font-size: 1.25rem;
    }
</style>
@endsection
