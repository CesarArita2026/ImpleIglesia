<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crear Billete de un aporte</h1>
        <form action="/tipobilletes" method="POST">
        @csrf
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif
        <label for="aporte_id">Aporte</label>
        <select name="aporte_id" id="aporte_id">
            <option value="">Seleccione una opcion</option>
            @foreach($aportes as $o)
                <option value="{{$o->id}}" @selected(old('aporte_id') == $o->id)>Aporte {{$o->id}} - {{$o->registro_familia->apellido}} ({{$o->tipo_aporte}})</option>
            @endforeach
        </select>
        <label for="billete_id">Billete</label>
        <select name="billete_id" id="billete_id">
            <option value="">Seleccione una opcion</option>
            @foreach($billetes as $o)
                <option value="{{$o->id}}" @selected(old('billete_id') == $o->id)>{{$o->nombre}}</option>
            @endforeach
        </select>
        <label for="cantidad_billetes">Cantidad de billetes</label>
        <input type="number" name="cantidad_billetes" id="cantidad_billetes" value="{{old('cantidad_billetes')}}" min="0">
        <input type="Submit" value="Guardar">
        </form>
        <a href="/tipobilletes">Volver</a>
</body>
</html>
