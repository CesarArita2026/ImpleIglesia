<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Inventario</h1>
    <form action="">
        <label for="">Fecha de entrada</label>
        <input type="text" value="{{$ver->fecha_entrada}}" readonly>
        <label for="">Stock</label>
        <input type="text" value="{{$ver->stock}}" readonly>
    </form>
    <a href="/inventarios">Volver</a>
</body>
</html>
