
@extends('layouts.app')
@section('content')

<head>
    <title>Alojamientos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Alojamientos</h2>

<a href="{{ route('alojamientos.create') }}" class="btn btn-primary mb-3">+ Nuevo</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Acciones</th>

        </tr>
    </thead>
    <tbody>
        @foreach($alojamientos as $a)
        <tr>
            <td>{{ $a->nombre }}</td>
            <td>{{ $a->descripcion }}</td>
            <td>${{ $a->precio }}</td>
            <td>{{ $a->cantidad }}</td>

            <td>
                <a class="btn btn-warning btn-sm" href="{{ route('alojamientos.edit', $a->id) }}">Editar</a>

                <form action="{{ route('alojamientos.destroy', $a->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>

                <form action="{{ route('alojamientos.select', $a->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-success btn-sm">Seleccionar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
@endsection
