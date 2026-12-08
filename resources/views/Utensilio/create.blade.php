<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Utensilio</h1>
        <form action="/utensilios" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="nombre">Producto</label>
        <input type="text" name="nombre" id="nombre" value="{{old('nombre')}}">
        <label for="categoria">Categoria</label>
        <input type="text" name="categoria" id="categoria" value="{{old('categoria')}}">
        <label for="descripcion">Descripcion</label>
        <input type="text" name="descripcion" id="descripcion" value="{{old('descripcion')}}">
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value="{{old('stock')}}" min="0">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/utensilios">Volver</a>
</body>
</html>
