<x-layouts.main>
    <x-slot:title>Listado de Usuarios</x-slot:title>

    <h1>Usuarios</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role ?? 'Usuario' }}</td>
                <td>
                    <a href="{{ route('admin.users.show', ['id' => $user->id]) }}" class="btn btn-primary btn-sm">Ver detalle</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.main>
