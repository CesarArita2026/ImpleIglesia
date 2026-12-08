<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ver Utensilio</h1>
    <form action="">
        <label for="">Producto</label>
        <input type="text" value="{{$ver->nombre}}" readonly>
        <label for="">Categoria</label>
        <input type="text" value="{{$ver->categoria}}" readonly>
        <label for="">Descripcion</label>
        <input type="text" value="{{$ver->descripcion}}" readonly>
        <label for="">Stock</label>
        <input type="text" value="{{$ver->inventario->stock}}" readonly>
    </form>
    <a href="/utensilios">Volver</a>
</body>
</html>
