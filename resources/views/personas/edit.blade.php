@extends('layout.app')
@section('content')
<h2>Editar Persona</h2>
<form action="{{ route('personas.update', $personas->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input name="nombre" id="nombre" type="text" value="{{ $personas->nombre }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="direccion" class="form-label">Direccion</label>
        <input name="direccion" id="direccion" class="form-control" value="{{$personas->direccion }}" required>
    </div>
    <div class="mb-3">
        <label for="correo" class="form-label">Correo</label>
        <input name="correo" id="correo" class="form-control" value="{{ $personas->correo }}"required>
    </div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Telefono</label>
        <input name="telefono" id="telefono" class="form-control" value="{{ $personas->telefono }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('personas.index') }}" class="btn btn-primary">Cancelar</a>
</form>

@endsection