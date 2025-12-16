<x-layouts.main>
    <x-slot:title>Detalles de {{ $note->title }}</x-slot:title>

    <h1>{{ $note->title }}</h1>
    <h4 class="text-muted">{{ $note->subtitle }}</h4>
    <p><strong>Fecha:</strong> {{ $note->date }}</p>

    @if($note->img)
        <div class="text-center mb-3">
            <img src="{{ asset('storage/'.$note->img) }}" 
                alt="{{ $note->img_description }}" 
                class="img-fluid"
                style="max-width:500px; border-radius:10px;">
        </div>
    @endif

    <p>{{ $note->content }}</p>

    <div class="mt-3">
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Volver</a>

        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('notes.edit', ['id' => $note->note_id]) }}" 
                class="btn btn-warning">Editar</a>
            @endif
        @endauth
    </div>

</x-layouts.main>
