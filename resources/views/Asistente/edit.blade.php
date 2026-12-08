<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Asistente</h1>
        <form action="/asistentes/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{$dato->nombre}}">
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" id="apellido" value="{{$dato->apellido}}">
        <label for="telefono">Telefono</label>
        <input type="text" name="telefono" id="telefono" value="{{$dato->telefono}}">
        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena" value="">
        <small>Deje en blanco para no cambiarla</small>
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/asistentes">Volver</a>
</body>
</html>
