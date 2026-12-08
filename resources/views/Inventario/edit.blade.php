<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Inventario</h1>
        <form action="/inventarios/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="fecha_entrada">Fecha de entrada</label>
        <input type="date" name="fecha_entrada" id="fecha_entrada" value="{{$dato->fecha_entrada}}">
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value="{{$dato->stock}}" min="0">
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/inventarios">Volver</a>
</body>
</html>
