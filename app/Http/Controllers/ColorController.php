<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $colores = Color::all();
        return view('colores.listado', compact('colores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('colores.formulario');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'codigo_hex' => 'nullable|string|max:7',
            'estado' => 'required|boolean'
        ]);

        Color::create($request->all());

        return redirect()->route('colores.index')
            ->with('success', 'Color creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $color = Color::findOrFail($id);
        return view('colores.edit', compact('color'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $color = Color::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'codigo_hex' => 'nullable|string|max:7',
            'estado' => 'required|boolean'
        ]);

        $color->update($request->all());

        return redirect()->route('colores.index')
            ->with('success', 'Color actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $color = Color::findOrFail($id);
        $color->delete();

        return redirect()->route('colores.index')
            ->with('success', 'Color eliminado exitosamente.');
    }
}