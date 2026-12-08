<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Billete</h1>
        <form action="/billetes/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="valor">Valor del billete (en lempiras)</label>
        <input type="number" name="valor" id="valor" value="{{$dato->valor}}" min="0">
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/billetes">Volver</a>
</body>
</html>
