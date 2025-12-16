<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? '' }} - Panel de Administrador Parkify</title>
    <link rel="stylesheet" href="<?= url('css/bootstrap.min.css');?>">
    <link rel="stylesheet" href="<?= url('css/styles.css');?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><img src="<?= url('images/logo.png');?>" alt="Logo de Parkify" width="150px"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li>
                    <x-nav-link route="home">Home</x-nav-link>
                </li>
                <li>
                    <x-nav-link route="notes.index">Novedades</x-nav-link>
                </li>
                <li>
                    <x-nav-link route="about">Nosotros</x-nav-link>
                </li>
                <li>
                    <x-nav-link route="garages.index">Garages</x-nav-link>
                </li>

                @auth
    @if(auth()->user()->role === 'admin')
        <li>
            <x-nav-link route="admin.users.index">Usuarios</x-nav-link>
        </li>
    @endif

    <li class="d-flex gap-2">
        <button class="nav-link" type="submit">{{ auth()->user()->email }}</button>
        <form action="{{ route('auth.logout') }}" method="post">
            @csrf
            <button class="nav-link" type="submit">Cerrar Sesión</button>
        </form>
    </li>
@else
    <li>
        <x-nav-link route="auth.login.show">Ingresar</x-nav-link>
    </li>
    <li>
        <x-nav-link route="auth.register.show">Registrarse</x-nav-link>
    </li>
@endauth


            </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-5 mb-5">
        @if(session()->has('feedback.message'))
            <div class="alert alert-{{ session('feedback.type', 'success') }}">
                {{ session('feedback.message') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer>
        <img src="<?= url('images/logo2.png');?>" alt="Logo de Parkify" width="100px">
        <p>&copy; Juan Cruz Rodríguez 2025</p>
    </footer>
    <script src="{{ url('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
