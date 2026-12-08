<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Asistente</h1>
        <form action="/asistentes" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{old('nombre')}}">
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" id="apellido" value="{{old('apellido')}}">
        <label for="telefono">Telefono</label>
        <input type="text" name="telefono" id="telefono" value="{{old('telefono')}}">
        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena" value="">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/asistentes">Volver</a>
</body>
</html>
