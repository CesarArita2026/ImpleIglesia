<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Estado de cuenta</h1>
        <form action="/estadocuentas/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="mes">Mes</label>
        <input type="month" name="mes" id="mes" value="{{$dato->mes}}">
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/estadocuentas">Volver</a>
</body>
</html>
