@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="text-primary">
                    <i class="bi bi-people me-2"></i>Administración de Usuarios
                </h1>
                <span class="badge bg-primary fs-6">{{ $users->count() }} usuarios</span>
            </div>

            <!-- Filtros -->
            <div class="mb-4">
                <div class="btn-group">
                    <a href="{{ route('profiles.index') }}" class="btn btn-primary">
                        <i class="bi bi-people me-1"></i>Todos
                    </a>
                    <a href="?filter=R" class="btn btn-success">
                        <i class="bi bi-filter me-1"></i>Usuarios con R
                    </a>
                </div>
            </div>

            <!-- Tabla de usuarios -->
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Fecha Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <i class="bi bi-person me-2"></i>
                                        {{ $user->name }}
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-warning">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle display-4 d-block mb-3"></i>
                    <h4>No hay usuarios disponibles</h4>
                    <p class="mb-0">No se encontraron usuarios que coincidan con los criterios.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection