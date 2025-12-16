<x-layouts.main>
    <x-slot:title>Detalles de {{ $garage->title }}</x-slot:title>

    <h1 class="mb-4">{{ $garage->title }}</h1>

    {{-- Imagen del garage --}}
    @if($garage->img)
        <div class="mb-4 text-center">
            <img 
                src="{{ url('storage/' . $garage->img) }}" 
                alt="{{ $garage->img_description ?? $garage->title }}"
                class="img-fluid rounded shadow-sm"
                style="max-height: 350px; object-fit: cover;"
            >
            @if($garage->img_description)
                <p class="text-muted mt-2">{{ $garage->img_description }}</p>
            @endif
        </div>
    @endif

    <h2 class="mt-4">Información del Garage</h2>

    <dl class="row mt-3">
        <dt class="col-sm-3">Dirección</dt>
        <dd class="col-sm-9">{{ $garage->address }}</dd>

        <dt class="col-sm-3">Teléfono</dt>
        <dd class="col-sm-9">{{ $garage->phone }}</dd>

        <dt class="col-sm-3">Precio por hora</dt>
        <dd class="col-sm-9">${{ number_format($garage->price_hour, 2, ',', '.') }}</dd>

        <dt class="col-sm-3">Capacidad total</dt>
        <dd class="col-sm-9">{{ $garage->capacity }} autos</dd>

        <dt class="col-sm-3">Lugares disponibles</dt>
        <dd class="col-sm-9">{{ $garage->available_spots }} lugares</dd>

        <dt class="col-sm-3">Horarios</dt>
        <dd class="col-sm-9">
            Abre: <strong>{{ $garage->open_time }}</strong><br>
            Cierra: <strong>{{ $garage->close_time }}</strong>
        </dd>
    </dl>

    <h2 class="mt-4">Descripción</h2>
    <p>{{ $garage->description }}</p>

    <div class="mt-4 d-flex gap-2">
        <a href="{{ route('garages.index') }}" class="btn btn-secondary">Volver al listado</a>

        @auth
            @if(auth()->user()->isAdmin())
                <a 
                    href="{{ route('garages.edit', ['id' => $garage->id]) }}" 
                    class="btn btn-warning"
                >
                    Editar
                </a>
            @endif
        @endauth
    </div>
</x-layouts.main>
