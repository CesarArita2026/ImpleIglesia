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
        @foreach ([['Nombre', 'Pedro'], ['Apellido', 'Soto'], ['Teléfono', '9999-0010']] as [$etiqueta, $valor])
            <div class="col-6 col-md-4"><div class="card card-body"><small class="text-body-secondary">{{ $etiqueta }}</small><strong class="fs-3 text-rol">{{ $valor }}</strong></div></div>
        @endforeach
    </div>
</section>

<section id="familias">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Familias</h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-familia">Registrar familia</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Apellido</th><th>Fecha de registro</th></tr></thead>
            <tbody id="lista-familias">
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

<section id="asistencia">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Asistencia de líderes</h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-asistencia">Agregar asistencia</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Líder</th><th>Fecha</th></tr></thead>
            <tbody id="lista-asistencia">
                @foreach ([
                    ['1', 'Carlos Mejía', '2026-11-15'],
                    ['2', 'Ana Reyes', '2026-11-15'],
                    ['3', 'Carlos Mejía', '2026-11-22'],
                    ['4', 'Ana Reyes', '2026-11-22']
                ] as [$c0, $c1, $c2])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section id="inventario">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-rol m-0">Inventario</h2><button class="btn btn-rol" data-bs-toggle="modal" data-bs-target="#modal-producto">Añadir producto</button>
    </div>
    <div class="card table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Stock</th><th>Añadir</th></tr></thead>
            <tbody id="lista-productos">
                @foreach ([
                    [1, 'Sillas plegables', 'Mobiliario', 50],
                    [2, 'Micrófono', 'Sonido', 4],
                    [3, 'Mesas', 'Mobiliario', 12],
                    [4, 'Bocinas', 'Sonido', 6],
                    [5, 'Biblias', 'Libros', 80],
                    [6, 'Proyector', 'Tecnología', 2],
                    [7, 'Cables HDMI', 'Tecnología', 10]
                ] as [$c0, $c1, $c2, $c3])
                    <tr><td>{{ $c0 }}</td><td>{{ $c1 }}</td><td>{{ $c2 }}</td><td>{{ $c3 }}</td><td><button class="btn btn-rol btn-sm btn-mas" type="button">+1</button></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
<div class="modal fade" id="modal-familia" tabindex="-1" aria-labelledby="modal-familia-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="#" class="modal-content" data-lista="lista-familias">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-familia-titulo">Registrar familia</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Apellido</label><input class="form-control" type="text" name="apellido" required></div>
                <div><label class="form-label">Fecha de registro</label><input class="form-control" type="date" name="fecha" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Registrar familia</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-asistencia" tabindex="-1" aria-labelledby="modal-asistencia-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="#" class="modal-content" data-lista="lista-asistencia">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-asistencia-titulo">Agregar asistencia</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Líder</label><select class="form-select" name="lider" required><option>Carlos Mejía</option><option>Ana Reyes</option></select></div>
                <div><label class="form-label">Fecha</label><input class="form-control" type="date" name="fecha" required></div>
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
        <form method="POST" action="#" class="modal-content" data-lista="lista-productos" data-boton="+1">
            @csrf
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

@push('scripts')
    <script src="{{ asset('js/registro.js') }}"></script>
@endpush
