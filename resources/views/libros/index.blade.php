@extends('layout.app')
@section('content')

    <h2 class="mb-3">Listado de Libros</h2>

    <a href="{{ route('libros.create') }}" class="btn btn-primary mb-3">Nuevo Libro</a>

    <table class="table table-bordered table-striped">
        <thead class="table">
            <tr>
                <th>Nombre</th>
                <th>Autor</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($libros as $libro)
            <tr>
                <td>{{ $libro->nombre }}</td>
                <td>{{ $libro->autor }}</td>
                <td>{{ $libro->descripcion }}</td>
                <td>
                    <!-- Botón Editar -->
                    <a href="{{ route('libros.edit', $libro->id) }}" class="btn btn-sm btn-primary">Editar</a>

                    <!-- Botón Eliminar -->
                    <form action="{{ route('libros.destroy', $libro->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-primary">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection

