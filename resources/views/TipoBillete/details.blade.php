<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Billete de un aporte</h1>
    <form action="">
        <label for="">Aporte</label>
        <input type="text" value="{{$ver->aporte_id}}" readonly>
        <label for="">Billete</label>
        <input type="text" value="{{$ver->billete->nombre}}" readonly>
        <label for="">Cantidad</label>
        <input type="text" value="{{$ver->cantidad_billetes}}" readonly>
    </form>
    <a href="/tipobilletes">Volver</a>
</body>
</html>
