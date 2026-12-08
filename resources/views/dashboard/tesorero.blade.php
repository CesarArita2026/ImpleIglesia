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
        @foreach ([['Diezmos', 'L ' . number_format($totalDiezmos, 2)], ['Primicias', 'L ' . number_format($totalPrimicias, 2)], ['Ofrendas', 'L ' . number_format($totalOfrendas, 2)]] as [$etiqueta, $valor])
            <div class="col-6 col-md-4"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="aportes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Aportes <a class="fs-6 ms-2" href="/aportes">Administrar</a> <a class="fs-6 ms-2" href="/tipobilletes">Billetes por aporte</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-aporte">Generar aporte</button>
    </div>
    <p class="text-body-secondary">Al generar un aporte se indica cuántos billetes de cada valor entraron, y el sistema calcula el total en lempiras.</p>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Familia</th><th>Tipo</th><th>Fecha</th><th>Cantidad</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($aportes as $aporte)
                    <tr><td>{{ $aporte->id }}</td><td>{{ $aporte->registro_familia->apellido }}</td><td>{{ $aporte->tipo_aporte }}</td><td>{{ $aporte->fecha_recibido }}</td><td>L {{ number_format($aporte->cantidad, 2) }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/aportes/{{ $aporte->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/aportes/{{ $aporte->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/aportes/eliminar/{{ $aporte->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-body-secondary">Todavía no hay aportes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="estado">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Estado de cuenta <a class="fs-6 ms-2" href="/estadocuentas">Administrar</a></h2>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Mes</th><th>Aportes</th><th>Total</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($estados as $estado)
                    <tr><td>{{ $estado->nombre_mes }}</td><td>{{ $estado->aportes_count }}</td><td>L {{ number_format($estado->aportes_sum_cantidad ?? 0, 2) }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/estadocuentas/{{ $estado->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/estadocuentas/{{ $estado->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/estadocuentas/eliminar/{{ $estado->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-body-secondary">Todavía no hay meses registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="billetes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Billetes <a class="fs-6 ms-2" href="/billetes">Administrar</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-billete">Agregar billete</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Billete</th><th>Cantidad</th><th>Total</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach ($billetes as $billete)
                    @php $cantidad = $billete->tipo_billetes_sum_cantidad_billetes ?? 0; @endphp
                    <tr><td>{{ $billete->nombre }}</td><td>{{ $cantidad }}</td><td>L {{ number_format($cantidad * $billete->valor, 2) }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/billetes/{{ $billete->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/billetes/{{ $billete->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/billetes/eliminar/{{ $billete->id }}">Eliminar</a></td>
                </tr>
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
                @forelse ($familias as $familia)
                    <tr><td>{{ $familia->id }}</td><td>{{ $familia->apellido }}</td><td>{{ $familia->fecha_registro }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-body-secondary">Todavía no hay familias registradas. Las registra el asistente.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modal-aporte" tabindex="-1" aria-labelledby="modal-aporte-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/aportes" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/tesorero">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-aporte-titulo">Generar aporte</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div>
                    <label class="form-label">Familia</label>
                    <select class="form-select" name="registro_familia_id" required>
                        <option value="">Seleccione una familia</option>
                        @foreach ($familias as $familia)
                            <option value="{{ $familia->id }}">{{ $familia->apellido }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="form-label">Tipo</label><select class="form-select" name="tipo_aporte" required><option>Diezmo</option><option>Primicia</option><option>Ofrenda</option></select></div>
                <div><label class="form-label">Fecha</label><input class="form-control" type="date" name="fecha_recibido" value="{{ date('Y-m-d') }}" required></div>
                <div>
                    <label class="form-label">Billetes recibidos (cuántos de cada uno)</label>
                    <div class="row g-2">
                        @foreach ($billetes as $billete)
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text">{{ $billete->nombre }}</span>
                                    <input class="form-control" type="number" name="billetes[{{ $billete->id }}]" min="0" placeholder="0">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Generar aporte</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-billete" tabindex="-1" aria-labelledby="modal-billete-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/billetes" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/tesorero">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-billete-titulo">Agregar billete</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Valor del billete (en lempiras)</label><input class="form-control" type="number" name="valor" min="1" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Agregar billete</button>
            </div>
        </form>
    </div>
</div>
@endsection
