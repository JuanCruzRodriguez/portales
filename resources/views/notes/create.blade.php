<x-layouts.main>
    <x-slot:title>Publicar nueva novedad</x-slot:title>

    <h1>Crear Nueva Nota</h1>

    <form action="{{ route('notes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title">Título</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="subtitle">Subtítulo</label>
            <input type="text" id="subtitle" name="subtitle" class="form-control" value="{{ old('subtitle') }}">
            @error('subtitle') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="content">Contenido</label>
            <textarea id="content" name="content" class="form-control">{{ old('content') }}</textarea>
            @error('content') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="date">Fecha</label>
            <input type="date" id="date" name="date" class="form-control" value="{{ old('date') }}">
            @error('date') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="img">Imagen</label>
            <input type="file" id="img" name="img" class="form-control">
            @error('img') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="img_description">Descripción de la Imagen</label>
            <input type="text" id="img_description" name="img_description" class="form-control" value="{{ old('img_description') }}">
            @error('img_description') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</x-layouts.main>
