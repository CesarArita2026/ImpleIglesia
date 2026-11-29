@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('content')
<div class="card card-body p-4 mx-auto mt-4 login">
    <img src="{{ asset('img/logo.png') }}" alt="MAD Copán" class="d-block mx-auto mb-3" height="150">
    <h1 class="h4 text-center text-rol mb-3">Iniciar sesión</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        @error('nombre') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        <button class="btn btn-rol w-100">Entrar</button>
    </form>
</div>
<script>
document.querySelectorAll('input[required]').forEach(campo => {
    campo.addEventListener('invalid', () => {
        if (campo.validity.valueMissing) {
            campo.setCustomValidity('Todos los campos son obligatorios');
        }
    });
    campo.addEventListener('input', () => campo.setCustomValidity(''));
});
</script>
@endsection
