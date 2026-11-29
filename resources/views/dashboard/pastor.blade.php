@extends('layouts.app')
@section('tema', 'pastor')
@section('panel', 'Panel del Pastor')
@section('sidebar')
    <a class="nav-link" href="#resumen">Resumen</a>
    <a class="nav-link" href="#aportes">Estado de cuenta</a>
    <a class="nav-link" href="#lideres">Líderes</a>
    <a class="nav-link" href="#tesoreros">Tesoreros</a>
    <a class="nav-link" href="#asistencia">Asistencia de líderes</a>
@endsection
@section('content')
<section id="resumen">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Resumen</h2>
    </div>
    <div class="row g-3">
        @foreach ([['Líderes', '12'], ['Tesoreros', '3'], ['Diezmos', 4], ['Primicias', 3]] as [$etiqueta, $valor])
            <div class="col-6 col-md-3"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="aportes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Estado de cuenta</h2><button id="btn-reporte" class="btn btn-rol" type="button">Generar reporte PDF</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0" id="tabla-aportes">
            <thead><tr><th>Familia</th><th>Tipo</th><th>Fecha</th></tr></thead>
            <tbody>
                @foreach ([
                    ['Soto', 'Diezmo', '2026-11-02'],
                    ['Díaz', 'Primicia', '2026-11-02'],
                    ['Flores', 'Diezmo', '2026-11-08'],
                    ['Ramos', 'Primicia', '2026-11-09'],
                    ['Castro', 'Diezmo', '2026-11-15'],
                    ['Soto', 'Primicia', '2026-11-16'],
                    ['Mena', 'Diezmo', '2026-11-18']
                ] as [$c0, $c1, $c2])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="lideres">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Líderes</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th></tr></thead>
            <tbody>
                @foreach ([
                    ['1', 'Carlos', 'Mejía', '9999-0001'],
                    ['2', 'Ana', 'Reyes', '9999-0002']
                ] as [$c0, $c1, $c2, $c3])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td><td>{{ $c3 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="tesoreros">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Tesoreros</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th></tr></thead>
            <tbody>
                @foreach ([
                    ['1', 'Luis', 'Paz', '9999-0003'],
                    ['2', 'Marta', 'Cruz', '9999-0004']
                ] as [$c0, $c1, $c2, $c3])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td><td>{{ $c3 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="asistencia">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Asistencia de líderes</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Líder</th><th>Asistente</th><th>Fecha</th></tr></thead>
            <tbody>
                @foreach ([
                    ['1', 'Carlos Mejía', 'Pedro Soto', '2026-11-15'],
                    ['2', 'Ana Reyes', 'Rosa Díaz', '2026-11-15']
                ] as [$c0, $c1, $c2, $c3])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td><td>{{ $c3 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.4/dist/jspdf.plugin.autotable.min.js"></script>
    <script src="{{ asset('js/logo-base64.js') }}"></script>
    <script src="{{ asset('js/reporte.js') }}"></script>
@endpush
