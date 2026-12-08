<header class="navbar sticky-top bg-rol px-3" data-bs-theme="dark">
    <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <img src="{{ asset('img/logo.png') }}" alt="MAD Copán" height="40" class="bg-white rounded p-1">
        <span>MAD Copán</span>
    </a>
    @hasSection('panel')
        <div class="d-flex align-items-center gap-3 text-white">
            <span class="d-none d-sm-inline">@yield('panel') · {{ session('usuario_nombre') }}</span>
            <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#modal-contrasena">Contraseña</button>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-light btn-sm">Cerrar sesión</button>
            </form>
        </div>
    @endif
</header>
