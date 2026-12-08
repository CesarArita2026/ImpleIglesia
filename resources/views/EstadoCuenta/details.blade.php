<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Estado de cuenta</h1>
    <form action="">
        <label for="">Mes</label>
        <input type="text" value="{{$ver->mes}}" readonly>
        <label for="">Aportes</label>
        <input type="text" value="{{$ver->aportes->count()}}" readonly>
        <label for="">Total</label>
        <input type="text" value="L {{number_format($ver->aportes->sum('cantidad'), 2)}}" readonly>
        <label for="">10%</label>
        <input type="text" value="L {{number_format($ver->aportes->sum('cantidad') * 0.10, 2)}}" readonly>
    </form>
    <a href="/estadocuentas">Volver</a>
</body>
</html>
