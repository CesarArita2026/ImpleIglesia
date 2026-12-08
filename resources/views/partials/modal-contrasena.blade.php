<div class="modal fade" id="modal-contrasena" tabindex="-1" aria-labelledby="modal-contrasena-titulo" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('contrasena') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modal-contrasena-titulo">Cambiar contraseña</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-grid gap-3">
                <div><label class="form-label">Contraseña actual</label><input class="form-control" type="password" name="contrasena_actual" required></div>
                <div><label class="form-label">Contraseña nueva</label><input class="form-control" type="password" name="contrasena_nueva" minlength="4" required></div>
                <div><label class="form-label">Repetir contraseña nueva</label><input class="form-control" type="password" name="contrasena_nueva_confirmation" minlength="4" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rol">Guardar contraseña</button>
            </div>
        </form>
    </div>
</div>
