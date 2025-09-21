@extends('layout.app')
@section('content')
    <h2>Crear Nuevo Prestamo</h2>
    
    <form action="{{ route('prestamos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="id_persona" class="form-label">Persona</label>
            <select name="id_persona" id="id_persona" class="form-select" required>
                <option value="">-- Seleccione una persona --</option>
                @foreach($personas as $persona)
                    <option value="{{ $persona->id }}">{{ $persona->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="id_libro" class="form-label">Libro</label>
            <select name="id_libro" id="id_libro" class="form-select" required>
                <option value="">-- Seleccione una persona --</option>
                @foreach ($libros as $lib )
                <option value="{{ $lib->id }}">{{ $lib->nombre }}</option>                
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="fec_prestamo" class="form-label">Fecha y hora del préstamo</label>
            <input type="date" name="fec_prestamo" id="fec_prestamo" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('prestamos.index') }}" class="btn btn-primary">Cancelar</a>
    </form>
@endsection
