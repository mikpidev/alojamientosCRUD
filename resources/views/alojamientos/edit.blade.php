<!DOCTYPE html>
<html>
<head>
    <title>Editar Alojamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Editar Alojamiento</h2>

<form method="POST" action="{{ route('alojamientos.update', $alojamiento->id) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="{{ $alojamiento->nombre }}" required>
    </div>

    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control">{{ $alojamiento->descripcion }}</textarea>
    </div>

    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="precio" class="form-control" value="{{ $alojamiento->precio }}" required>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('alojamientos.index') }}" class="btn btn-secondary">Volver</a>
</form>

</body>
</html>
