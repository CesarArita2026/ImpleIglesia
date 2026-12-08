<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Asistencia de lider</h1>
    <form action="">
        <label for="">Lider</label>
        <input type="text" value="{{$ver->lider->nombre}}" readonly>
        <label for="">Fecha</label>
        <input type="text" value="{{$ver->fecha}}" readonly>
    </form>
    <a href="/asistencias">Volver</a>
</body>
</html>
