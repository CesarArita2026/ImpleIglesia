<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Familia</h1>
        <form action="/familias/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" id="apellido" value="{{$dato->apellido}}">
        <label for="fecha_registro">Fecha de registro</label>
        <input type="date" name="fecha_registro" id="fecha_registro" value="{{$dato->fecha_registro}}">
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/familias">Volver</a>
</body>
</html>
