<x-layouts.main>
    <x-slot:title>Panel de Administración</x-slot:title>

    <h1 class="mb-4 text-center">Panel de Administración</h1>

    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-lg w-100 py-4 fs-4 fw-bold">Usuarios</a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('garages.index') }}" class="btn btn-success btn-lg w-100 py-4 fs-4 fw-bold">Garages</a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('notes.index') }}" class="btn btn-warning btn-lg w-100 py-4 fs-4 fw-bold text-dark">Novedades</a>
        </div>
    </div>
</x-layouts.main>
