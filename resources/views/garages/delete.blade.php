<x-layouts.main>
    <x-slot:title>Confirmar eliminación de {{ $garage->title }}</x-slot:title>

    <h1>Confirmación necesaria</h1>
    <p>¿Está seguro que quiere eliminar el garage <strong>{{ $garage->title }}</strong>?</p>

    <h2>{{ $garage->title }}</h2>

    <dl>
        <dt>Precio</dt>
        <dd>${{ $garage->price_hour }}</dd>
        <dt>Dirección</dt>
        <dd>{{ $garage->address }}</dd>
        <dt>Teléfono</dt>
        <dd>{{ $garage->phone }}</dd>
    </dl>

    <h3>Detalles</h3>
    <div>{{ $garage->description }}</div>

    <form action="{{ route('garages.destroy', ['id' => $garage->id]) }}" method="post">
        @csrf
        <button type="submit" class="btn btn-danger">Eliminar</button>
        <a href="{{ route('garages.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</x-layouts.main>
