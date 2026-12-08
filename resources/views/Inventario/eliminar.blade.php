<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Inventario</h1>
        <form action="/inventarios/{{$eliminado->id}}" method="POST">
        @csrf
        @method('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}" readonly>
        <label for="">Fecha de entrada</label>
        <input type="text" value="{{$eliminado->fecha_entrada}}" readonly>
        <label for="">Stock</label>
        <input type="text" value="{{$eliminado->stock}}" readonly>
        <p>Al eliminar este registro tambien se eliminan los registros que dependen de el.</p>
        <input type="Submit" value="Eliminar">
        </form>
        <a href="/inventarios">Cancelar</a>
</body>
</html>
