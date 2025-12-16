<x-layouts.main>
    <x-slot:title>Iniciar Sesión</x-slot:title>

    <h1>Iniciar Sesión</h1>

    <form action="{{route('auth.login.process')}}" method="post" class="col-md-6" width="">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-parkify-primary mt-3">Ingresar</button>
    </form>
</x-layouts.main>