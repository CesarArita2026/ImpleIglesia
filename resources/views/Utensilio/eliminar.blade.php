<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Utensilio</h1>
        <form action="/utensilios/{{$eliminado->id}}" method="POST">
        @csrf
        @method('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}" readonly>
        <label for="">Producto</label>
        <input type="text" value="{{$eliminado->nombre}}" readonly>
        <label for="">Categoria</label>
        <input type="text" value="{{$eliminado->categoria}}" readonly>
        <label for="">Descripcion</label>
        <input type="text" value="{{$eliminado->descripcion}}" readonly>
        <label for="">Stock</label>
        <input type="text" value="{{$eliminado->inventario->stock}}" readonly>
        <p>Al eliminar este registro tambien se eliminan los registros que dependen de el.</p>
        <input type="Submit" value="Eliminar">
        </form>
        <a href="/utensilios">Cancelar</a>
</body>
</html>
