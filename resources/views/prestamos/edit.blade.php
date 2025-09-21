@extends('layout.app')
@section('content')
    <h2>Editar Prestamo</h2>
    
    <form action="{{ route('prestamos.update', $prestamos->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="id_persona" class="form-label">Persona</label>
            <select name="id_persona" id="id_persona" class="form-select" required>
                <option value="">-- Seleccione una persona --</option>
                @foreach($personas as $persona)
                    <option value="{{ $persona->id }}"
                    {{ $persona->id == $prestamos->id_persona ? 'selected' : '' }}>
                    {{ $persona->nombre}}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="id_libro" class="form-label">Libro</label>
            <select name="id_libro" id="id_libro" class="form-select" required>
                <option value="">-- Seleccione un Libro --</option>
                @foreach ($libros as $lib )
                    <option value="{{ $lib->id }}" 
                        {{ $lib->id == $prestamos->id_libro ? 'selected' : '' }}>
                        {{ $lib->nombre }}
                    </option>                
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="fec_prestamo" class="form-label">Fecha y hora del préstamo</label>
            <input type="date" name="fec_prestamo" id="fec_prestamo" 
                   class="form-control" 
                   value="{{ $prestamos->fec_prestamo->format('Y-m-d') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('prestamos.index') }}" class="btn btn-primary">Cancelar</a>
    </form>
@endsection
