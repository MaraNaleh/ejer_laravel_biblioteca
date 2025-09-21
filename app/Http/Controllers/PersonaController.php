<?php

namespace App\Http\Controllers;

use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use App\Models\Personas;

class PersonaController extends Controller
{
    public function index()
    {
        $personas= Personas::all();
        return view('personas.index', compact('personas'));
    }

    public function create()
    {
        return view('personas.create');
    }

    public function store(Request $request)
    {
        //Personas::created($request->all());
        Personas::create([
            'nombre' => $request->nombre,
            'direccion' => $request->direccion,
            'correo' => $request->correo,
            'telefono'=>$request->telefono
        ]);
        return redirect()->route('personas.index');
    }

    public function edit($id)
    {
        $personas= Personas::findOrFail($id);
         return view('personas.edit', compact('personas')); 

    }

    public function update(Request $request, $id)
    {
        $personas= Personas::findOrFail($id);
        Personas::update($request->all());
         return view('personas.edit', compact('personas')); 
    }

    public function destroy($id)
    {
        $personas= Personas::findOrFail($id);
        $personas->delete();
        return redirect()->route('personas.index');
    }
}
