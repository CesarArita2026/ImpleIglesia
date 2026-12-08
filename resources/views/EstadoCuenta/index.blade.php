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
       <h1>Lista de estados de cuenta</h1>

        <a href="/estadocuentas/create" class="theme-primary btn-solid btn-styled">Crear Estado de cuenta</a>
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
                    <td>Mes</td>
                    <td>Aportes</td>
                    <td>Total</td>
                    <td>10%</td>
                    <td>Editar</td>
                    <td>Eliminar</td>
                    <td>Ver</td>
                </tr>
            </thead>
            @foreach($estados as $estado)
            <tbody>
                 <tr>
                    <td>{{$estado->id}}</td>
                    <td>{{$estado->nombre_mes}}</td>
                    <td>{{$estado->aportes->count()}}</td>
                    <td>L {{number_format($estado->aportes->sum('cantidad'), 2)}}</td>
                    <td>L {{number_format($estado->aportes->sum('cantidad') * 0.10, 2)}}</td>
                    <td><a href="/estadocuentas/{{$estado->id}}/edit" class="btn-solid theme-info">Editar</a></td>
                    <td><a href="/estadocuentas/eliminar/{{$estado->id}}" class="btn-solid theme-danger">Eliminar</a></td>
                    <td><a href="/estadocuentas/{{$estado->id}}" class="btn-solid theme-accent">Ver</a></td>
                </tr>
            </tbody>
            @endforeach

        </table>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
  </body>
</html>
