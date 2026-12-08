<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Asistente</h1>
    <form action="">
        <label for="">Nombre</label>
        <input type="text" value="{{$ver->nombre}}" readonly>
        <label for="">Apellido</label>
        <input type="text" value="{{$ver->apellido}}" readonly>
        <label for="">Telefono</label>
        <input type="text" value="{{$ver->telefono}}" readonly>
    </form>
    <a href="/asistentes">Volver</a>
</body>
</html>
