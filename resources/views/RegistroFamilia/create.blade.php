<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Familia</h1>
        <form action="/familias" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" id="apellido" value="{{old('apellido')}}">
        <label for="fecha_registro">Fecha de registro</label>
        <input type="date" name="fecha_registro" id="fecha_registro" value="{{old('fecha_registro')}}">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/familias">Volver</a>
</body>
</html>
