<x-layouts.main>
    <x-slot:title>Publicar nuevo garage</x-slot:title>

    @if($errors->any())
    <div class= "alert alert-danger">Hay errores o faltan completar campos en el formulario</div>
    {{collect($errors->all()) -> join(' : ')}}
    @endif

    <h1>Publicar garage</h1>

    <form action="{{route('garages.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="title">Título</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control @error('title') is-invalid @enderror"
                @error('title')
                    aria-invalid="true"
                    aria-errormessage="error-title"
                @enderror
                value="{{old('title')}}"
            >
            @error('title')
            <div class= "text-danger" id="error-title">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="description">Descripción</label>
            <textarea
                type="text"
                id="description"
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                @error('description')
                    aria-invalid="true"
                    aria-errormessage="error-description"
                @enderror
            >{{old('description')}}</textarea>
            @error('description')
            <div class= "text-danger" id="error-description">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="address">Dirección</label>
            <input
                type="text"
                id="address"
                name="address"
                class="form-control @error('address') is-invalid @enderror"
                @error('address')
                    aria-invalid="true"
                    aria-errormessage="error-address"
                @enderror
                value="{{old('address')}}"
            >
            @error('address')
            <div class= "text-danger" id="error-address">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="phone">Teléfono</label>
            <input
                type="text"
                id="phone"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                @error('phone')
                    aria-invalid="true"
                    aria-errormessage="error-phone"
                @enderror
                value="{{old('phone')}}"
            >
            @error('phone')
            <div class= "text-danger" id="error-phone">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="open_time">Hora de apertura</label>
            <input
                type="time"
                id="open_time"
                name="open_time"
                class="form-control @error('open_time') is-invalid @enderror"
                @error('open_time')
                    aria-invalid="true"
                    aria-errormessage="error-open_time"
                @enderror
                value="{{old('open_time')}}"
            >
            @error('open_time')
            <div class= "text-danger" id="error-open_time">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="close_time">Hora de cierre</label>
            <input
                type="time"
                id="close_time"
                name="close_time"
                class="form-control @error('address') is-invalid @enderror"
                @error('close_time')
                    aria-invalid="true"
                    aria-errormessage="error-close_time"
                @enderror
                value="{{old('close_time')}}"
            >
            @error('close_time')
            <div class= "text-danger" id="error-close_time">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="capacity">Capacidad</label>
            <input
                type="text"
                id="capacity"
                name="capacity"
                class="form-control @error('capacity') is-invalid @enderror"
                @error('capacity')
                    aria-invalid="true"
                    aria-errormessage="error-capacity"
                @enderror
                value="{{old('capacity')}}"
            >
            @error('capacity')
            <div class= "text-danger" id="error-capacity">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="available_spots">Lugares Disponibles</label>
            <input
                type="text"
                id="available_spots"
                name="available_spots"
                class="form-control @error('available_spots') is-invalid @enderror"
                @error('available_spots')
                    aria-invalid="true"
                    aria-errormessage="error-available_spots"
                @enderror
                value="{{old('available_spots')}}"
            >
            @error('available_spots')
            <div class= "text-danger" id="error-available_spots">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="price_hour">Precio</label>
            <input
                type="text"
                id="price_hour"
                name="price_hour"
                class="form-control @error('price_hour') is-invalid @enderror"
                @error('price_hour')
                    aria-invalid="true"
                    aria-errormessage="price_hour"
                @enderror
                value="{{old('price_hour')}}"
            >
            @error('price_hour')
            <div class= "text-danger" id="error-price_hour">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="img">Imágenes</label>
            <input
                type="file"
                id="img"
                name="img"
                class="form-control @error('img') is-invalid @enderror"
                @error('img')
                    aria-invalid="true"
                    aria-errormessage="error-img"
                @enderror
                value="{{old('img')}}"
            >
            @error('img')
            <div class= "text-danger" id="error-img">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="img_description">Descripción de imagen</label>
            <input
                type="text"
                id="img_description"
                name="img_description"
                class="form-control @error('img_description') is-invalid @enderror"
                @error('img_description')
                    aria-invalid="true"
                    aria-errormessage="error-img_description"
                @enderror
                value="{{old('img_description')}}"
            >
            @error('img_description')
            <div class= "text-danger" id="error-img_decription">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn btn-primary">Publicar</button>
        </div>
    </form>
</x-layouts.main>