<x-layouts.main>
    <x-slot:title>Editar garage</x-slot:title>

    @if($errors->any())
    <div class="alert alert-danger">Hay errores o faltan completar campos en el formulario</div>
    {{ collect($errors->all())->join(' : ') }}
    @endif

    <h1>Editar garage</h1>

    <form action="{{ route('garages.update', ['id' => $garage->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Título</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $garage->title) }}"
                aria-invalid="@error('title') true @enderror"
                aria-errormessage="error-title"
            >
            @error('title')
            <div class="text-danger" id="error-title">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="description">Descripción</label>
            <textarea
                id="description"
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                aria-invalid="@error('description') true @enderror"
                aria-errormessage="error-description"
            >{{ old('description', $garage->description) }}</textarea>
            @error('description')
            <div class="text-danger" id="error-description">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="address">Dirección</label>
            <input
                type="text"
                id="address"
                name="address"
                class="form-control @error('address') is-invalid @enderror"
                value="{{ old('address', $garage->address) }}"
                aria-invalid="@error('address') true @enderror"
                aria-errormessage="error-address"
            >
            @error('address')
            <div class="text-danger" id="error-address">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="phone">Teléfono</label>
            <input
                type="text"
                id="phone"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $garage->phone) }}"
                aria-invalid="@error('phone') true @enderror"
                aria-errormessage="error-phone"
            >
            @error('phone')
            <div class="text-danger" id="error-phone">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="open_time">Hora de apertura</label>
            <input
                type="time"
                id="open_time"
                name="open_time"
                class="form-control @error('open_time') is-invalid @enderror"
                value="{{ old('open_time', $garage->open_time) }}"
                aria-invalid="@error('open_time') true @enderror"
                aria-errormessage="error-open_time"
            >
            @error('open_time')
            <div class="text-danger" id="error-open_time">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="close_time">Hora de cierre</label>
            <input
                type="time"
                id="close_time"
                name="close_time"
                class="form-control @error('close_time') is-invalid @enderror"
                value="{{ old('close_time', $garage->close_time) }}"
                aria-invalid="@error('close_time') true @enderror"
                aria-errormessage="error-close_time"
            >
            @error('close_time')
            <div class="text-danger" id="error-close_time">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="capacity">Capacidad</label>
            <input
                type="text"
                id="capacity"
                name="capacity"
                class="form-control @error('capacity') is-invalid @enderror"
                value="{{ old('capacity', $garage->capacity) }}"
                aria-invalid="@error('capacity') true @enderror"
                aria-errormessage="error-capacity"
            >
            @error('capacity')
            <div class="text-danger" id="error-capacity">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="available_spots">Lugares Disponibles</label>
            <input
                type="text"
                id="available_spots"
                name="available_spots"
                class="form-control @error('available_spots') is-invalid @enderror"
                value="{{ old('available_spots', $garage->available_spots) }}"
                aria-invalid="@error('available_spots') true @enderror"
                aria-errormessage="error-available_spots"
            >
            @error('available_spots')
            <div class="text-danger" id="error-available_spots">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="price_hour">Precio</label>
            <input
                type="text"
                id="price_hour"
                name="price_hour"
                class="form-control @error('price_hour') is-invalid @enderror"
                value="{{ old('price_hour', $garage->price_hour) }}"
                aria-invalid="@error('price_hour') true @enderror"
                aria-errormessage="error-price_hour"
            >
            @error('price_hour')
            <div class="text-danger" id="error-price_hour">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="img">Imágenes</label>
            <input
                type="file"
                id="img"
                name="img"
                class="form-control @error('img') is-invalid @enderror"
                aria-invalid="@error('img') true @enderror"
                aria-errormessage="error-img"
            >
            @error('img')
            <div class="text-danger" id="error-img">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="img_description">Descripción de imagen</label>
            <input
                type="text"
                id="img_description"
                name="img_description"
                class="form-control @error('img_description') is-invalid @enderror"
                value="{{ old('img_description', $garage->img_description) }}"
                aria-invalid="@error('img_description') true @enderror"
                aria-errormessage="error-img_description"
            >
            @error('img_description')
            <div class="text-danger" id="error-img_description">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Actualizar</button>
    </form>
</x-layouts.main>
