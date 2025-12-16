<x-layouts.main>
    <x-slot:title>Editar nota</x-slot:title>

    <form action="{{ route('notes.update', ['id' => $note->note_id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title">Título</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $note->title) }}">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="subtitle">Subtítulo</label>
            <input type="text" id="subtitle" name="subtitle" class="form-control" value="{{ old('subtitle', $note->subtitle) }}">
            @error('subtitle') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="content">Contenido</label>
            <textarea id="content" name="content" class="form-control">{{ old('content', $note->content) }}</textarea>
            @error('content') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="date">Fecha</label>
            <input type="date" id="date" name="date" class="form-control" value="{{ old('date', $note->date) }}">
            @error('date') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="img">Imagen</label>
            <input type="file" id="img" name="img" class="form-control">
            @if($note->img)
                <img src="{{ asset('storage/'.$note->img) }}" alt="{{ $note->img_description }}" class="img-thumbnail mt-2" style="max-width:150px;">
            @endif
            @error('img') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="delete_img" id="delete_img" value="1">
            <label class="form-check-label" for="delete_img">
                Eliminar imagen actual
            </label>
        </div>

        <div class="mb-3">
            <label for="img_description">Descripción de la Imagen</label>
            <input type="text" id="img_description" name="img_description" class="form-control" value="{{ old('img_description', $note->img_description) }}">
            @error('img_description') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</x-layouts.main>
