<?php

namespace App\Http\Controllers;
use App\Models\Libros;
use App\Models\Personas;
use App\Models\Prestamos;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{

    public function index()
    {
        $prestamos= Prestamos::all();
        Return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $personas = Personas::all(); // Trae todas las personas
        $libros = Libros::all();     // Trae todos los libros
        Return view('prestamos.create', compact('personas','libros'));
    }


    public function store(Request $request)
    {
        //Prestamos::created($request->all());
        Prestamos::create([
            'id_persona' => $request->id_persona,
            'id_libro' => $request->id_libro,
            'fec_prestamo' => $request->fec_prestamo,
        ]);

        return redirect()->route('prestamos.index');
    }

    public function edit($id)
    {
        $personas = Personas::all(); // Trae todas las personas
        $libros = Libros::all();  
        $prestamos= Prestamos::findOrFail($id);
        Return view('prestamos.edit', compact('prestamos', 'libros', 'personas'));
    }

    public function update(Request $request, $id)
    {
        $prestamos= Prestamos::findOrFail($id);
        $prestamos->update($request->all());
        return redirect()->route('prestamos.index');
    }

    public function destroy($id)
    {
        $prestamos=Prestamos::findOrFail($id);
        $prestamos->delete();
         return redirect()->route('prestamos.index');
    }
}
