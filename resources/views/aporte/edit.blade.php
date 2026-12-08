<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Aporte</h1>
        <form action="/aportes/{{$dato->id}}" method="POST">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="">Id</label>
        <input type="text" name="id" id="id" value="{{$dato->id}}" readonly>
        <label for="registro_familia_id">Familia</label>
        <select name="registro_familia_id" id="registro_familia_id">
            <option value="">Seleccione una opcion</option>
            @foreach($familias as $o)
                <option value="{{$o->id}}" @selected($dato->registro_familia_id == $o->id)>{{$o->apellido}}</option>
            @endforeach
        </select>
        <label for="tipo_aporte">Tipo</label>
        <select name="tipo_aporte" id="tipo_aporte">
            <option @selected($dato->tipo_aporte == 'Diezmo')>Diezmo</option>
            <option @selected($dato->tipo_aporte == 'Primicia')>Primicia</option>
            <option @selected($dato->tipo_aporte == 'Ofrenda')>Ofrenda</option>
        </select>
        <label for="fecha_recibido">Fecha</label>
        <input type="date" name="fecha_recibido" id="fecha_recibido" value="{{$dato->fecha_recibido}}">
        <p>Billetes recibidos (cuantos de cada uno)</p>
        @foreach($billetes as $b)
            <label for="">{{$b->nombre}}</label>
            <input type="number" name="billetes[{{$b->id}}]" min="0" value="{{$cantidades[$b->id] ?? 0}}">
        @endforeach
        <input type="Submit" value="Actualizar">
        </form>
        <a href="/aportes">Volver</a>
</body>
</html>
