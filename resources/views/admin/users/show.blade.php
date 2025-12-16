<x-layouts.main>
    <x-slot:title>Detalle de {{ $user->email }}</x-slot:title>

    <h1>Usuario: {{ $user->email }}</h1>
    <p><strong>ID:</strong> {{ $user->id }}</p>
    <p><strong>Rol:</strong> {{ $user->role ?? 'Usuario' }}</p>

    <h2>Garages reservados</h2>
    @if($user->garages->count() > 0)
        <ul>
            @foreach($user->garages as $garage)
                <li>{{ $garage->title }} - ${{ $garage->price_hour }}</li>
            @endforeach
        </ul>
    @else
        <p>Este usuario no tiene garages reservados.</p>
    @endif

    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-3">Volver al listado</a>
</x-layouts.main>
