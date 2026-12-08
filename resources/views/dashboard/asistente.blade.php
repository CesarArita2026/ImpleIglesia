@extends('layouts.app')
@section('tema', 'asistente')
@section('panel', 'Panel del Asistente')
@section('sidebar')
    <a class="nav-link" href="#perfil">Mi perfil</a>
    <a class="nav-link" href="#familias">Familias</a>
    <a class="nav-link" href="#asistencia">Asistencia de líderes</a>
    <a class="nav-link" href="#inventario">Inventario</a>
@endsection
@section('content')
<section id="perfil">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Mi perfil</h2>
    </div>
    <div class="row g-3">
        @foreach ([['Nombre', $asistente->nombre], ['Apellido', $asistente->apellido], ['Teléfono', $asistente->telefono ?? '-']] as [$etiqueta, $valor])
            <div class="col-6 col-md-4"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="familias">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Familias <a class="fs-6 ms-2" href="/familias">Administrar</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-familia">Registrar familia</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Apellido</th><th>Fecha de registro</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($familias as $familia)
                    <tr><td>{{ $familia->id }}</td><td>{{ $familia->apellido }}</td><td>{{ $familia->fecha_registro }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/familias/{{ $familia->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/familias/{{ $familia->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/familias/eliminar/{{ $familia->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-body-secondary">Todavía no hay familias registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="asistencia">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Asistencia de líderes <a class="fs-6 ms-2" href="/asistencias">Administrar</a> <a class="fs-6 ms-2" href="/lideres">Líderes</a></h2>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modal-lider">Registrar líder</button>
            <button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-asistencia">Agregar asistencia</button>
        </div>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Líder</th><th>Fecha</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($asistencias as $asistencia)
                    <tr><td>{{ $asistencia->id }}</td><td>{{ $asistencia->lider->nombre }} {{ $asistencia->lider->apellido }}</td><td>{{ $asistencia->fecha }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/asistencias/{{ $asistencia->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/asistencias/{{ $asistencia->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/asistencias/eliminar/{{ $asistencia->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-body-secondary">Todavía no hay asistencias registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section id="inventario">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Inventario <a class="fs-6 ms-2" href="/utensilios">Administrar</a> <a class="fs-6 ms-2" href="/inventarios">Entradas</a></h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-producto">Añadir producto</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Stock</th><th>Añadir</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($utensilios as $utensilio)
                    <tr>
                        <td>{{ $utensilio->id }}</td><td>{{ $utensilio->nombre }}</td><td>{{ $utensilio->categoria }}</td><td>{{ $utensilio->inventario->stock }}</td>
                        <td>
                            <form method="POST" action="/inventarios/{{ $utensilio->inventario_id }}/sumar" class="m-0">
                                @csrf
                                <button class="btn btn-rol btn-sm" type="submit">+1</button>
                            </form>
                        </td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="/utensilios/{{ $utensilio->id }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="/utensilios/{{ $utensilio->id }}/edit">Editar</a> <a class="btn btn-sm btn-outline-danger" href="/utensilios/eliminar/{{ $utensilio->id }}">Eliminar</a></td>
                </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-body-secondary">Todavía no hay productos en el inventario.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modal-familia" tabindex="-1" aria-labelledby="modal-familia-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/familias" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/asistente">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-familia-titulo">Registrar familia</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Apellido</label><input class="form-control" type="text" name="apellido" required></div>
                <div><label class="form-label">Fecha de registro</label><input class="form-control" type="date" name="fecha_registro" value="{{ date('Y-m-d') }}" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Registrar familia</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-lider" tabindex="-1" aria-labelledby="modal-lider-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/lideres" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/asistente">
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

<div class="modal fade" id="modal-asistencia" tabindex="-1" aria-labelledby="modal-asistencia-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/asistencias" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/asistente">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-asistencia-titulo">Agregar asistencia</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div>
                    <label class="form-label">Líder</label>
                    <select class="form-select" name="lider_id" required>
                        <option value="">Seleccione un líder</option>
                        @foreach ($lideres as $lider)
                            <option value="{{ $lider->id }}">{{ $lider->nombre }} {{ $lider->apellido }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="form-label">Fecha</label><input class="form-control" type="date" name="fecha" value="{{ date('Y-m-d') }}" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Agregar asistencia</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-producto" tabindex="-1" aria-labelledby="modal-producto-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/utensilios" class="modal-content">
            @csrf
            <input type="hidden" name="volver" value="/asistente">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-producto-titulo">Añadir producto</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Producto</label><input class="form-control" type="text" name="nombre" required></div>
                <div><label class="form-label">Categoría</label><input class="form-control" type="text" name="categoria" required></div>
                <div><label class="form-label">Stock</label><input class="form-control" type="number" name="stock" min="1" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Añadir producto</button>
            </div>
        </form>
    </div>
</div>
@endsection
