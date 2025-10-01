@extends('libros.layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center rounded-top-4">
                    <h3 class="mb-0">Editar Libro</h3>
                    <a href="{{ route('libros.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('libros.update', $libro->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Título -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Título</label>
                            <input type="text" name="titulo" 
                                   class="form-control custom-input @error('titulo') is-invalid @enderror" 
                                   value="{{ old('titulo', $libro->titulo) }}" required>
                            @error('titulo') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <!-- Autor -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Autor</label>
                            <input type="text" name="autor" 
                                   class="form-control custom-input @error('autor') is-invalid @enderror" 
                                   value="{{ old('autor', $libro->autor) }}" required>
                            @error('autor') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <!-- Año -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Año</label>
                            <input type="number" name="anio" 
                                   class="form-control custom-input @error('anio') is-invalid @enderror" 
                                   value="{{ old('anio', $libro->anio) }}" required>
                            @error('anio') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <!-- Editorial -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Editorial</label>
                            <input type="text" name="editorial" 
                                   class="form-control custom-input @error('editorial') is-invalid @enderror" 
                                   value="{{ old('editorial', $libro->editorial) }}">
                            @error('editorial') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('libros.index') }}" class="btn btn-outline-secondary custom-btn">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success custom-btn px-4">
                                <i class="bi bi-check-circle"></i> Actualizar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos personalizados -->
<style>
    .custom-input {
        border-radius: 12px;
        transition: all 0.3s ease-in-out;
    }
    .custom-input:focus {
        border-color: #198754;
        box-shadow: 0 0 8px rgba(25, 135, 84, 0.5);
        transform: scale(1.02);
    }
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
    }
    .card-header {
        font-size: 1.25rem;
    }
</style>
@endsection
