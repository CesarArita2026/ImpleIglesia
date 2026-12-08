<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Billete</h1>
    <form action="">
        <label for="">Billete</label>
        <input type="text" value="{{$ver->nombre}}" readonly>
        <label for="">Valor</label>
        <input type="text" value="{{$ver->valor}}" readonly>
    </form>
    <a href="/billetes">Volver</a>
</body>
</html>
