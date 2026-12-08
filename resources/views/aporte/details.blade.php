<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Aporte</h1>
    <form action="">
        <label for="">Familia</label>
        <input type="text" value="{{$ver->registro_familia->apellido}}" readonly>
        <label for="">Tipo</label>
        <input type="text" value="{{$ver->tipo_aporte}}" readonly>
        <label for="">Fecha</label>
        <input type="text" value="{{$ver->fecha_recibido}}" readonly>
        <label for="">Cantidad</label>
        <input type="text" value="{{$ver->cantidad}}" readonly>
        <p>Billetes</p>
        @foreach($ver->tipo_billetes as $fila)
            <label for="">{{$fila->billete->nombre}}</label>
            <input type="text" value="{{$fila->cantidad_billetes}}" readonly>
        @endforeach
    </form>
    <a href="/aportes">Volver</a>
</body>
</html>
