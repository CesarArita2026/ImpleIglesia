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
       <h1>Lista de billetes de los aportes</h1>

        <a href="/tipobilletes/create" class="theme-primary btn-solid btn-styled">Crear Billete de un aporte</a>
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
                    <td>Aporte</td>
                    <td>Billete</td>
                    <td>Cantidad</td>
                    <td>Editar</td>
                    <td>Eliminar</td>
                    <td>Ver</td>
                </tr>
            </thead>
            @foreach($tipobilletes as $tipobillete)
            <tbody>
                 <tr>
                    <td>{{$tipobillete->id}}</td>
                    <td>{{$tipobillete->aporte_id}}</td>
                    <td>{{$tipobillete->billete->nombre}}</td>
                    <td>{{$tipobillete->cantidad_billetes}}</td>
                    <td><a href="/tipobilletes/{{$tipobillete->id}}/edit" class="btn-solid theme-info">Editar</a></td>
                    <td><a href="/tipobilletes/eliminar/{{$tipobillete->id}}" class="btn-solid theme-danger">Eliminar</a></td>
                    <td><a href="/tipobilletes/{{$tipobillete->id}}" class="btn-solid theme-accent">Ver</a></td>
                </tr>
            </tbody>
            @endforeach

        </table>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
  </body>
</html>
