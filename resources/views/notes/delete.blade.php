<x-layouts.main>
    <h1>Eliminar Novedad</h1>

    <p>¿Estás seguro que querés eliminar la novedad <strong>{{ $note->title }}</strong>?</p>

    <form action="{{ route('notes.destroy', ['id' => $note->note_id]) }}" method="post">
        @csrf
        <button type="submit" class="btn btn-danger">Sí, eliminar</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</x-layouts.main>
