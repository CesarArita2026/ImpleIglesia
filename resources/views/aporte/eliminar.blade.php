<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Aporte</h1>
        <form action="/aportes/{{$eliminado->id}}" method="POST">
        @csrf
        @method('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}" readonly>
        <label for="">Familia</label>
        <input type="text" value="{{$eliminado->registro_familia->apellido}}" readonly>
        <label for="">Tipo</label>
        <input type="text" value="{{$eliminado->tipo_aporte}}" readonly>
        <label for="">Fecha</label>
        <input type="text" value="{{$eliminado->fecha_recibido}}" readonly>
        <label for="">Cantidad</label>
        <input type="text" value="{{$eliminado->cantidad}}" readonly>
        <p>Al eliminar este registro tambien se eliminan los registros que dependen de el.</p>
        <input type="Submit" value="Eliminar">
        </form>
        <a href="/aportes">Cancelar</a>
</body>
</html>
