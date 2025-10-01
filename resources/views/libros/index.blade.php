@extends('libros.layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white rounded-top-4">
                    <h3 class="mb-0">Lista de Libros</h3>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0 align-middle text-center">
                            <thead class="table-success">
                                <tr>
                                    <th scope="col">#ID</th>
                                    <th scope="col">Título</th>
                                    <th scope="col">Autor</th>
                                    <th scope="col">Año</th>
                                    <th scope="col">Editorial</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($libros as $libro)
                                <tr>
                                    <td>{{ $libro->id }}</td>
                                    <td><strong>{{ $libro->titulo }}</strong></td>
                                    <td>{{ $libro->autor }}</td>
                                    <td>{{ $libro->anio }}</td>
                                    <td>{{ $libro->editorial ?? '—' }}</td>
                                    <td>
                                        <a href="{{ route('libros.show', $libro) }}" class="btn btn-sm btn-info custom-btn">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                        <a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-warning custom-btn">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </a>
                                        <form action="{{ route('libros.destroy', $libro) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger custom-btn" onclick="return confirm('¿Seguro que quieres eliminar este libro?')">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No hay libros registrados.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Botón fuera de la tabla -->
            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('libros.create') }}" class="btn btn-success custom-btn px-4">
                    <i class="bi bi-plus-circle"></i> Agregar Libro
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Estilos personalizados -->
<style>
    .custom-btn {
        transition: all 0.3s ease-in-out;
        border-radius: 8px;
    }
    .custom-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .card {
        border-radius: 16px;
    }
    .card-header h3 {
        font-size: 1.4rem;
        font-weight: bold;
    }
    table thead {
        font-size: 0.95rem;
        text-transform: uppercase;
    }
    table tbody tr:hover {
        background-color: rgba(25, 135, 84, 0.1) !important;
        transition: background-color 0.3s ease-in-out;
    }
</style>
@endsection
