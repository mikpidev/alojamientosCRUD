<!DOCTYPE html>
<html>
<head>
    <title>Crear Alojamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Crear Alojamiento</h2>

<form method="POST" action="{{ route('alojamientos.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="precio" class="form-control" required>
    </div>
    

    <div class="mb-3">
        <label>Cantidad</label>
        <input type="number" name="cantidad" class="form-control" required>
    </div>

    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('alojamientos.index') }}" class="btn btn-secondary">Volver</a>
</form>

</body>
</html>
