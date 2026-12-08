<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Inventario</h1>
        <form action="/inventarios" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="fecha_entrada">Fecha de entrada</label>
        <input type="date" name="fecha_entrada" id="fecha_entrada" value="{{old('fecha_entrada')}}">
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value="{{old('stock')}}" min="0">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/inventarios">Volver</a>
</body>
</html>
