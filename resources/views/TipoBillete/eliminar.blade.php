<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Billete de un aporte</h1>
        <form action="/tipobilletes/{{$eliminado->id}}" method="POST">
        @csrf
        @method('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}" readonly>
        <label for="">Aporte</label>
        <input type="text" value="{{$eliminado->aporte_id}}" readonly>
        <label for="">Billete</label>
        <input type="text" value="{{$eliminado->billete->nombre}}" readonly>
        <label for="">Cantidad</label>
        <input type="text" value="{{$eliminado->cantidad_billetes}}" readonly>
        <p>Al eliminar este registro tambien se eliminan los registros que dependen de el.</p>
        <input type="Submit" value="Eliminar">
        </form>
        <a href="/tipobilletes">Cancelar</a>
</body>
</html>
