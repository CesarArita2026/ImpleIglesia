<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Familia</h1>
    <form action="">
        <label for="">Apellido</label>
        <input type="text" value="{{$ver->apellido}}" readonly>
        <label for="">Fecha de registro</label>
        <input type="text" value="{{$ver->fecha_registro}}" readonly>
    </form>
    <a href="/familias">Volver</a>
</body>
</html>
