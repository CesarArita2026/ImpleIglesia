<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Asistencia de lider</h1>
        <form action="/asistencias/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="lider_id">Lider</label>
        <select name="lider_id" id="lider_id">
            <option value="">Seleccione una opcion</option>
            @foreach($lideres as $o)
                <option value="{{$o->id}}" @selected($dato->lider_id == $o->id)>{{$o->nombre}} {{$o->apellido}}</option>
            @endforeach
        </select>
        <label for="fecha">Fecha</label>
        <input type="date" name="fecha" id="fecha" value="{{$dato->fecha}}">
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/asistencias">Volver</a>
</body>
</html>
