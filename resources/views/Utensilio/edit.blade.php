<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Utensilio</h1>
        <form action="/utensilios/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="nombre">Producto</label>
        <input type="text" name="nombre" id="nombre" value="{{$dato->nombre}}">
        <label for="categoria">Categoria</label>
        <input type="text" name="categoria" id="categoria" value="{{$dato->categoria}}">
        <label for="descripcion">Descripcion</label>
        <input type="text" name="descripcion" id="descripcion" value="{{$dato->descripcion}}">
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value="{{$dato->inventario->stock}}" min="0">
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/utensilios">Volver</a>
</body>
</html>
