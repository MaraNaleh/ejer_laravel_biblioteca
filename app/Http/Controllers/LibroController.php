<?php

namespace App\Http\Controllers;

use App\Models\Libros; 
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {   
        $libros = Libros::all();
        return view('libros.index', compact('libros')); 
    }

    public function create()
    {
        return view('libros.create'); 
    }

    public function store(Request $request)
    {
        Libros::create($request->all());

        return redirect()->route('libros.index')->with('success', 'Libro creado correctamente.');
    }

    public function show($id)
    {
        $libros = Libros::findOrFail($id);
        return view('libros.show', compact('libros'));
    }

    public function edit($id)
    {
        $libros = Libros::findOrFail($id); 
        return view('libros.edit', compact('libros')); 

    }

    public function update(Request $request, $id)
    {
        $libros = Libros::findOrFail($id);
        $libros->update($request->all());

        return redirect()->route('libros.index')->with('success', 'Libro actualizado correctamente.');

    }

    public function destroy($id)
    {
        $libro = Libros::findOrFail($id);
        $libro->delete();

        return redirect()->route('libros.index')->with('success', 'Libro eliminado correctamente.');

    }
}
