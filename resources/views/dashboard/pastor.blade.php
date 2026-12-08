@extends('layouts.app')
@section('tema', 'pastor')
@section('panel', 'Panel del Pastor')
@section('sidebar')
    <a class="nav-link" href="#resumen">Resumen</a>
    <a class="nav-link" href="#aportes">Estado de cuenta</a>
    <a class="nav-link" href="#lideres">Líderes</a>
    <a class="nav-link" href="#tesoreros">Tesoreros</a>
    <a class="nav-link" href="#asistentes">Asistentes</a>
    <a class="nav-link" href="#asistencia">Asistencia de líderes</a>
@endsection
@section('content')
<section id="resumen">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Resumen <a class="fs-6 ms-2" href="/pastores">Pastores</a></h2>
    </div>
    <div class="row g-3">
        @foreach ([['Líderes', $lideres->count()], ['Tesoreros', $tesoreros->count()], ['Diezmos', 'L ' . number_format($totalDiezmos, 2)], ['Primicias', 'L ' . number_format($totalPrimicias, 2)]] as [$etiqueta, $valor])
            <div class="col-6 col-md-3"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="aportes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Estado de cuenta</h2>
        <div class="d-flex gap-2">
            <select id="mes-reporte" class="form-select">
                <option value="">Seleccione el mes</option>
                @foreach ($estados as $estado)
                    <option value="{{ $estado->id }}">{{ $estado->nombre_mes }}</option>
                @endforeach
            </select>
            <button id="btn-reporte" class="btn btn-rol text-nowrap" type="button" data-url="{{ url('/reporte') }}">Generar reporte PDF</button>
        </div>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0" id="tabla-aportes">
            <thead><tr><th>Familia</th><th>Tipo</th><th>Fecha</th><th>Cantidad</th></tr></thead>
            <tbody>
                @forelse ($aportes as $aporte)
                    <tr><td>{{ $aporte->registro_familia->apellido }}</td><td>{{ $aporte->tipo_aporte }}</td><td>{{ $aporte->fecha_recibido }}</td><td>L {{ number_format($aporte->cantidad, 2) }}</td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-body-secondary">Todavía no hay aportes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="lideres">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Líderes <a class="fs-6 ms-2" href="/lideres">Administrar</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-lider">Registrar líder</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($lideres as $lider)
                    <tr><td>{{ $lider->id }}</td><td>{{ $lider->nombre }}</td><td>{{ $lider->apellido }}</td><td>{{ $lider->telefono ?? '-' }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/lideres/{{ $lider->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/lideres/{{ $lider->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/lideres/eliminar/{{ $lider->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary">Todavía no hay líderes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="tesoreros">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Tesoreros <a class="fs-6 ms-2" href="/tesoreros">Administrar</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-tesorero">Registrar tesorero</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($tesoreros as $tesorero)
                    <tr><td>{{ $tesorero->id }}</td><td>{{ $tesorero->nombre }}</td><td>{{ $tesorero->apellido }}</td><td>{{ $tesorero->telefono ?? '-' }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/tesoreros/{{ $tesorero->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/tesoreros/{{ $tesorero->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/tesoreros/eliminar/{{ $tesorero->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary">Todavía no hay tesoreros registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="asistentes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Asistentes <a class="fs-6 ms-2" href="/asistentes">Administrar</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-asistente">Registrar asistente</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($asistentes as $asistente)
                    <tr><td>{{ $asistente->id }}</td><td>{{ $asistente->nombre }}</td><td>{{ $asistente->apellido }}</td><td>{{ $asistente->telefono ?? '-' }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/asistentes/{{ $asistente->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/asistentes/{{ $asistente->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/asistentes/eliminar/{{ $asistente->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary">Todavía no hay asistentes registrados.</td></tr>
                @endforelse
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
                @forelse ($asistencias as $asistencia)
                    <tr>
                        <td>{{ $asistencia->id }}</td>
                        <td>{{ $asistencia->lider->nombre }} {{ $asistencia->lider->apellido }}</td>
                        <td>{{ $asistencia->asistente ? $asistencia->asistente->nombre . ' ' . $asistencia->asistente->apellido : '-' }}</td>
                        <td>{{ $asistencia->fecha }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-body-secondary">Todavía no hay asistencias registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modal-lider" tabindex="-1" aria-labelledby="modal-lider-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/lideres" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/pastor">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-lider-titulo">Registrar líder</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Nombre</label><input class="form-control" type="text" name="nombre" required></div>
                <div><label class="form-label">Apellido</label><input class="form-control" type="text" name="apellido" required></div>
                <div><label class="form-label">Teléfono (opcional)</label><input class="form-control" type="text" name="telefono"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Registrar líder</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-tesorero" tabindex="-1" aria-labelledby="modal-tesorero-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/tesoreros" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/pastor">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-tesorero-titulo">Registrar tesorero</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Nombre (con este nombre inicia sesión)</label><input class="form-control" type="text" name="nombre" required></div>
                <div><label class="form-label">Apellido</label><input class="form-control" type="text" name="apellido" required></div>
                <div><label class="form-label">Teléfono (opcional)</label><input class="form-control" type="text" name="telefono"></div>
                <div><label class="form-label">Contraseña</label><input class="form-control" type="password" name="contrasena" minlength="4" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Registrar tesorero</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-asistente" tabindex="-1" aria-labelledby="modal-asistente-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/asistentes" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/pastor">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-asistente-titulo">Registrar asistente</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Nombre (con este nombre inicia sesión)</label><input class="form-control" type="text" name="nombre" required></div>
                <div><label class="form-label">Apellido</label><input class="form-control" type="text" name="apellido" required></div>
                <div><label class="form-label">Teléfono (opcional)</label><input class="form-control" type="text" name="telefono"></div>
                <div><label class="form-label">Contraseña</label><input class="form-control" type="password" name="contrasena" minlength="4" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Registrar asistente</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.4/dist/jspdf.plugin.autotable.min.js"></script>
    <script src="{{ asset('js/logo-base64.js') }}"></script>
    <script src="{{ asset('js/reporte.js') }}"></script>
@endpush
