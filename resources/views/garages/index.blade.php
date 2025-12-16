<x-layouts.main>
    <x-slot:title>Listado de Garages</x-slot:title>
    <h1>Listado de Garages</h1>

    @auth
        @if(auth()->user()->isAdmin())
            <div>
                <a href="{{ route('garages.create')}}" class="btn btn-parkify-primary mt-3 mb-4">Publicar nuevo garage</a>
            </div>
        @endif
    @endauth

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($garages as $garage)
            <tr>
                <td>{{ $garage->title }}</td>
                <td>${{ $garage->price_hour }}</td>
                <td>{{ $garage->address }}</td>
                <td>{{ $garage->phone }}</td>
                <td>
                    <a href="{{ route('garages.show', ['id' => $garage->id]) }}" class="btn btn-parkify-primary btn-sm">Ver Garage</a>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('garages.edit', ['id' => $garage->id]) }}" class="btn btn-warning btn-sm">Editar</a>
                            <a href="{{ route('garages.delete', ['id' => $garage->id]) }}" class="btn btn-danger btn-sm">Eliminar</a>
                        @endif
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.main>
