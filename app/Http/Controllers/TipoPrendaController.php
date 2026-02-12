<?php

namespace App\Http\Controllers;

use App\Models\TipoPrenda;
use Illuminate\Http\Request;

class TipoPrendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipoPrendas = TipoPrenda::all();
        return view('tipo_prendas.listado', compact('tipoPrendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tipo_prendas.formulario');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'estado' => 'required|boolean'
        ]);

        TipoPrenda::create($request->all());

        return redirect()->route('tipo-prendas.index')
            ->with('success', 'Tipo de prenda creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tipoPrenda = TipoPrenda::findOrFail($id);
        return view('tipo_prendas.edit', compact('tipoPrenda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tipoPrenda = TipoPrenda::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'estado' => 'required|boolean'
        ]);

        $tipoPrenda->update($request->all());

        return redirect()->route('tipo-prendas.index')
            ->with('success', 'Tipo de prenda actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tipoPrenda = TipoPrenda::findOrFail($id);
        $tipoPrenda->delete();

        return redirect()->route('tipo-prendas.index')
            ->with('success', 'Tipo de prenda eliminado exitosamente.');
    }
}