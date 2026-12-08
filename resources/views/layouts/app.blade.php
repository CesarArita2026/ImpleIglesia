<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MAD Copán')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/madcopan.css') }}" rel="stylesheet">
</head>
{{-- $tema: pastor | tesorero | asistente | lider --}}
<body class="theme-@yield('tema', 'pastor') bg-body-tertiary">

@include('partials.navbar')

<div class="container-fluid">
    <div class="row">
        @hasSection('sidebar')
            <nav class="col-md-3 col-lg-2 bg-body border-end p-3">
                <div class="nav flex-md-column">@yield('sidebar')</div>
            </nav>
            <main class="col-md-9 col-lg-10 p-4 d-grid gap-5 align-content-start">
                @include('partials.mensajes')
                @yield('content')
            </main>
        @else
            <main class="col-12 p-4">
                @include('partials.mensajes')
                @yield('content')
            </main>
        @endif
    </div>
</div>

@if (session('rol'))
    @include('partials.modal-contrasena')
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
