<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Aporte</h1>
        <form action="/aportes" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="registro_familia_id">Familia</label>
        <select name="registro_familia_id" id="registro_familia_id">
            <option value="">Seleccione una opcion</option>
            @foreach($familias as $o)
                <option value="{{$o->id}}" @selected(old('registro_familia_id') == $o->id)>{{$o->apellido}}</option>
            @endforeach
        </select>
        <label for="tipo_aporte">Tipo</label>
        <select name="tipo_aporte" id="tipo_aporte">
            <option>Diezmo</option>
            <option>Primicia</option>
            <option>Ofrenda</option>
        </select>
        <label for="fecha_recibido">Fecha</label>
        <input type="date" name="fecha_recibido" id="fecha_recibido" value="{{old('fecha_recibido')}}">
        <p>Billetes recibidos (cuantos de cada uno)</p>
        @foreach($billetes as $b)
            <label for="">{{$b->nombre}}</label>
            <input type="number" name="billetes[{{$b->id}}]" min="0" value="">
        @endforeach
        <input type="Submit" value="Guardar">
        </form>
        <a href="/aportes">Volver</a>
</body>
</html>
