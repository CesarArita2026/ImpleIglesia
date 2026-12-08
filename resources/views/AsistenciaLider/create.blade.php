<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Asistencia de lider</h1>
        <form action="/asistencias" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="lider_id">Lider</label>
        <select name="lider_id" id="lider_id">
            <option value="">Seleccione una opcion</option>
            @foreach($lideres as $o)
                <option value="{{$o->id}}" @selected(old('lider_id') == $o->id)>{{$o->nombre}} {{$o->apellido}}</option>
            @endforeach
        </select>
        <label for="fecha">Fecha</label>
        <input type="date" name="fecha" id="fecha" value="{{old('fecha')}}">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/asistencias">Volver</a>
</body>
</html>
