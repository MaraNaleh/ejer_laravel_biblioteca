@extends('layout.app')
@section('content')

    <h2 >Crear Persona Nueva</h2>

    <form action="{{ route('personas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text "name="nombre" id="nombre" class="form-control"required>
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Direccion</label>
            <input type="text "name="direccion" id="direccion" class="form-control"required>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">Correo</label>
            <input type="text "name="correo" id="correo" class="form-control"required>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Telefono</label>
            <input type="text "name="telefono" id="telefono" class="form-control"required>
        </div>
        <button type="submit" class="btn  btn-primary">Guardar</button>
        <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection