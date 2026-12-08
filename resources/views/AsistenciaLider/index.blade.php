<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
  </head>
  <body>

  <div class="container">
       <h1>Lista de asistencias de lideres</h1>

        <a href="/asistencias/create" class="theme-primary btn-solid btn-styled">Crear Asistencia de lider</a>
        <a href="/{{session('rol')}}">Volver al panel</a>
        @if (session('exito'))
            <p>{{session('exito')}}</p>
        @endif
        @if ($errors->any())
            <p>{{ $errors->first() }}</p>
        @endif

        <table class="table table-striped">
            <thead>
                <tr>
                    <td>Codigo</td>
                    <td>Lider</td>
                    <td>Fecha</td>
                    <td>Asistente</td>
                    <td>Editar</td>
                    <td>Eliminar</td>
                    <td>Ver</td>
                </tr>
            </thead>
            @foreach($asistencias as $asistencia)
            <tbody>
                 <tr>
                    <td>{{$asistencia->id}}</td>
                    <td>{{$asistencia->lider->nombre}} {{$asistencia->lider->apellido}}</td>
                    <td>{{$asistencia->fecha}}</td>
                    <td>{{$asistencia->asistente ? $asistencia->asistente->nombre : '-'}}</td>
                    <td><a href="/asistencias/{{$asistencia->id}}/edit" class="btn-solid theme-info">Editar</a></td>
                    <td><a href="/asistencias/eliminar/{{$asistencia->id}}" class="btn-solid theme-danger">Eliminar</a></td>
                    <td><a href="/asistencias/{{$asistencia->id}}" class="btn-solid theme-accent">Ver</a></td>
                </tr>
            </tbody>
            @endforeach

        </table>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
  </body>
</html>
