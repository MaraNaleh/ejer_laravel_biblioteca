@extends('layout.app') {{-- si tu layout está en resources/views/layout.blade.php --}}

@section('content')
    <h2 class="mb-3">Listado de Personas</h2>

    <a href="{{ route('personas.create') }}" class="btn btn-primary mb-3">Nueva Persona</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($personas as $per)
                <tr>
                    <td>{{ $per->nombre }}</td>
                    <td>{{ $per->direccion }}</td>
                    <td>{{ $per->telefono }}</td>
                    <td>{{ $per->correo }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('personas.edit', $per->id) }}" class="btn btn-primary">Editar</a>
                        <form action="{{ route('personas.destroy', $per->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-primary">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay personas registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
