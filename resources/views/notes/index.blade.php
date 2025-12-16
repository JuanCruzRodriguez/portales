<x-layouts.main>
    <x-slot:title>Listado de Notas</x-slot:title>

    <h1>Novedades</h1>

    @auth
        @if(auth()->user()->isAdmin())
            <div>
                <a href="{{ route('notes.create')}}" class="btn btn-parkify-primary mt-3 mb-4">Publicar nueva novedad</a>
            </div>
        @endif
    @endauth

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Título</th>
                <th>Subtítulo</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notes as $note)
            <tr>
                <td>
                    @if($note->img)
                        <img src="{{ asset('storage/'.$note->img) }}" 
                            alt="{{ $note->img_description }}" 
                            style="width:70px; height:auto; border-radius:5px;">
                    @else
                        <span class="text-muted">Sin imagen</span>
                    @endif
                </td>

                <td>{{ $note->title }}</td>
                <td>{{ $note->subtitle }}</td>
                <td>{{ $note->date }}</td>

                <td>
                    <a href="{{ route('notes.show', ['id' => $note->note_id]) }}" 
                    class="btn btn-parkify-primary btn-sm">Ver Novedad</a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('notes.edit', ['id' => $note->note_id]) }}" 
                            class="btn btn-warning btn-sm">Editar</a>

                            <form action="{{ route('notes.destroy', ['id' => $note->note_id]) }}" 
                                method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar esta nota?')">
                                    Eliminar
                                </button>
                            </form>
                        @endif
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</x-layouts.main>
