@extends('layouts.app')
@section('tema', 'tesorero')
@section('panel', 'Panel del Tesorero')
@section('sidebar')
    <a class="nav-link" href="#resumen">Resumen</a>
    <a class="nav-link" href="#aportes">Aportes</a>
    <a class="nav-link" href="#estado">Estado de cuenta</a>
    <a class="nav-link" href="#billetes">Billetes</a>
    <a class="nav-link" href="#familias">Familias</a>
@endsection
@section('content')
<section id="resumen">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Resumen</h2>
    </div>
    <div class="row g-3">
        @foreach ([['Diezmos', 4], ['Primicias', 3], ['Ofrendas', 'L 1,000']] as [$etiqueta, $valor])
            <div class="col-6 col-md-4"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="aportes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Aportes</h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-aporte">Generar aporte</button>
    </div>
    <p class="text-body-secondary">Los diezmos y primicias se entregan al pastor, quien los cuenta y genera el reporte.</p>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Familia</th><th>Tipo</th><th>Fecha</th><th>Cantidad</th></tr></thead>
            <tbody id="lista-aportes">
                @foreach ([
                    [1, 'Soto', 'Diezmo', '2026-11-02', '-'],
                    [2, 'Díaz', 'Primicia', '2026-11-02', '-'],
                    [3, 'López', 'Ofrenda', '2026-11-08', 'L 300'],
                    [4, 'Flores', 'Diezmo', '2026-11-08', '-'],
                    [5, 'Ramos', 'Primicia', '2026-11-09', '-'],
                    [6, 'Mena', 'Ofrenda', '2026-11-15', 'L 500'],
                    [7, 'Castro', 'Diezmo', '2026-11-15', '-'],
                    [8, 'Soto', 'Primicia', '2026-11-16', '-'],
                    [9, 'Díaz', 'Ofrenda', '2026-11-16', 'L 200'],
                    [10, 'Mena', 'Diezmo', '2026-11-18', '-']
                ] as [$c0, $c1, $c2, $c3, $c4])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td><td>{{ $c3 }}</td><td>{{ $c4 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="estado">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Estado de cuenta</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Mes</th><th>Aportes</th><th>Total</th></tr></thead>
            <tbody>
                @foreach ([
                    ['Octubre', '52', 'L 11,200'],
                    ['Noviembre', '58', 'L 12,400']
                ] as [$c0, $c1, $c2])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="billetes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Billetes</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Billete</th><th>Cantidad</th></tr></thead>
            <tbody>
                @foreach ([
                    ['L 100', '40'],
                    ['L 500', '12']
                ] as [$c0, $c1])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="familias">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Familias</h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Apellido</th><th>Fecha de registro</th></tr></thead>
            <tbody>
                @foreach ([
                    [1, 'Soto', '2026-02-10'],
                    [2, 'Díaz', '2026-03-22'],
                    [3, 'López', '2026-04-05'],
                    [4, 'Flores', '2026-05-17'],
                    [5, 'Ramos', '2026-06-14'],
                    [6, 'Mena', '2026-08-02'],
                    [7, 'Castro', '2026-09-20']
                ] as [$c0, $c1, $c2])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
<div class="modal fade" id="modal-aporte" tabindex="-1" aria-labelledby="modal-aporte-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="#" class="modal-content" data-lista="lista-aportes">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-aporte-titulo">Generar aporte</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Familia</label><select class="form-select" name="familia" required><option>Soto</option><option>Díaz</option><option>López</option><option>Flores</option><option>Ramos</option><option>Mena</option><option>Castro</option></select></div>
                <div><label class="form-label">Tipo</label><select class="form-select" name="tipo" required><option>Diezmo</option><option>Primicia</option><option>Ofrenda</option></select></div>
                <div><label class="form-label">Fecha</label><input class="form-control" type="date" name="fecha" required></div>
                <div><label class="form-label">Cantidad (solo ofrendas)</label><input class="form-control" type="number" name="cantidad" min="1" data-prefijo="L " disabled></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Generar aporte</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/registro.js') }}"></script>
@endpush
