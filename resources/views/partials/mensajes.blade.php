@if (session('exito'))
    <div class="alert alert-success mb-0">{{ session('exito') }}</div>
@endif

@if ($errors->any() && ! request()->routeIs('login'))
    <div class="alert alert-danger mb-0">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
