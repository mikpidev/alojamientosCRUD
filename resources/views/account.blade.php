@extends('layouts.app')
@section('content')

<head>
    <title>Mi Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

    <h2>Mis alojamientos seleccionados</h2>

    <table class="table table-bordered">
        <h4>Usuarios y sus alojamientos</h4>

        @foreach($users as $u)
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                {{ $u->name }} ({{ $u->email }})
            </div>
            <ul class="list-group list-group-flush">
                @forelse($u->alojamientos as $a)
                <li class="list-group-item">{{ $a->nombre }} - ${{ $a->precio }}</li>
                @empty
                <li class="list-group-item text-muted">No tiene alojamientos asignados</li>
                @endforelse
            </ul>
        </div>
        @endforeach
        
        {{-- Verificar si hay alojamientos --}}
        @if(isset($alojamientos) && $alojamientos->count() > 0)
        <h3>
            @if(isset($filtro_aplicado))
            {{ $filtro_aplicado }}
            @else
            Mis Alojamientos
            @endif
        </h3>

        @foreach($alojamientos as $alojamiento)
        <div class="alojamiento">
            <h4>{{ $alojamiento->nombre }}</h4>
            <p>{{ $alojamiento->descripcion }}</p>
            <span>Precio: ${{ number_format($alojamiento->precio, 2) }}</span>
        </div>
        @endforeach
        @else
        <p>No se encontraron alojamientos.</p>
        @endif

</body>
@endsection