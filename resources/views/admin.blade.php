<!DOCTYPE html>
<html>
<head>
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Panel Admin</h2>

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

</body>
</html>
