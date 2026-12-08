<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Estado de cuenta</h1>
        <form action="/estadocuentas" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="mes">Mes</label>
        <input type="month" name="mes" id="mes" value="{{old('mes')}}">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/estadocuentas">Volver</a>
</body>
</html>
