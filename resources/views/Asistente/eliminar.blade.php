<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Asistente</h1>
        <form action="/asistentes/{{$eliminado->id}}" method="POST">
        @csrf
        @method('DELETE')
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$eliminado->id}}" readonly>
        <label for="">Nombre</label>
        <input type="text" value="{{$eliminado->nombre}}" readonly>
        <label for="">Apellido</label>
        <input type="text" value="{{$eliminado->apellido}}" readonly>
        <label for="">Telefono</label>
        <input type="text" value="{{$eliminado->telefono}}" readonly>
        <p>Al eliminar este registro tambien se eliminan los registros que dependen de el.</p>
        <input type="Submit" value="Eliminar">
        </form>
        <a href="/asistentes">Cancelar</a>
</body>
</html>
