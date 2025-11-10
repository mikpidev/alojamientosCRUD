@extends('layouts.app')
@section('content')
<head>
    <title>Mi Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Mis alojamientos seleccionados</h2>

<table class="table table-bordered">
    <thead>
        <tr><th>Nombre</th><th>Precio</th><th>Acción</th></tr>
    </thead>
    <tbody>
        @foreach($alojamientos as $a)
        <tr>
            <td>{{ $a->nombre }}</td>
            <td>${{ $a->precio }}</td>
            <td>
                <form action="{{ route('alojamientos.unselect', $a->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Quitar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
@endsection