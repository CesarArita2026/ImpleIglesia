<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Billete</h1>
        <form action="/billetes" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="valor">Valor del billete (en lempiras)</label>
        <input type="number" name="valor" id="valor" value="{{old('valor')}}" min="0">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/billetes">Volver</a>
</body>
</html>
