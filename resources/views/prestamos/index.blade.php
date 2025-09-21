@extends('layout.app')
@section('content')
    <h2 class="mb-3">Listados de Prestamos</h2>
    <a href="{{ route('prestamos.create') }}" class="btn btn-primary">Nuevo Prestamo</a>
    <table class="table table-bordered table-striped">
        <thead class="table">
            <tr>
                <th>Persona</th>
                <th>Libro</th>
                <th>Fecha Prestamo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($prestamos as $pres)
            <tr>
                <td>{{ $pres->persona->nombre }}</td>
                <td>{{ $pres->libro->nombre }}</td>
                <td>{{ $pres->fec_prestamo }}</td>
                <td>
                    <a href="{{ route('prestamos.edit', $pres->id) }}"class="btn btn-primary">Editar</a>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
@endsection
