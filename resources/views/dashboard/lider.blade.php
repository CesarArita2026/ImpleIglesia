@extends('layouts.app')
@section('tema', 'lider')
@section('panel', 'Panel del Líder')
@section('sidebar')
    <a class="nav-link" href="#resumen">Resumen</a>
    <a class="nav-link" href="#asistentes">Mis asistentes</a>
    <a class="nav-link" href="#asistencia">Asistencia</a>
@endsection
@section('content')
<section id="resumen">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Resumen</h2>
    </div>
    <div class="row g-3">
        @foreach ([['Asistentes a cargo', 7]] as [$etiqueta, $valor])
            <div class="col-6 col-md-4"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="asistentes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Mis asistentes</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th></tr></thead>
            <tbody>
                @foreach ([
                    [1, 'Pedro', 'Soto', '9999-0010'],
                    [2, 'Rosa', 'Díaz', '9999-0011'],
                    [3, 'Mario', 'López', '9999-0012'],
                    [4, 'Elena', 'Flores', '9999-0013'],
                    [5, 'Jorge', 'Ramos', '9999-0014'],
                    [6, 'Sofía', 'Mena', '9999-0015'],
                    [7, 'Daniel', 'Castro', '9999-0016']
                ] as [$c0, $c1, $c2, $c3])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td><td>{{ $c3 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="asistencia">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Asistencia</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Fecha</th><th>Asistente</th></tr></thead>
            <tbody>
                @foreach ([
                    ['2026-11-15', 'Pedro Soto'],
                    ['2026-11-15', 'Rosa Díaz'],
                    ['2026-11-22', 'Mario López'],
                    ['2026-11-22', 'Elena Flores']
                ] as [$c0, $c1])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
