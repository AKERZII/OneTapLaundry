<?php

namespace App\Http\Controllers;

use App\Models\TipoPrenda;
use Illuminate\Http\Request;

class TipoPrendaController extends Controller
{
    public function index()
    {
        $tipoPrendas = TipoPrenda::orderBy('id')->get();

        return view('tipo_prendas.listado', compact('tipoPrendas'));
    }

    public function create()
    {
        return view('tipo_prendas.formulario');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'estado' => 'required|boolean',
        ]);

        TipoPrenda::create($validated);

        return redirect()->route('tipo-prendas.index')
            ->with('success', 'Tipo de prenda creado exitosamente.');
    }

    public function show($id)
    {
        $tipoPrenda = TipoPrenda::with('productos')->findOrFail($id);

        return view('tipo_prendas.show', compact('tipoPrenda'));
    }

    public function edit($id)
    {
        $tipoPrenda = TipoPrenda::findOrFail($id);

        return view('tipo_prendas.edit', compact('tipoPrenda'));
    }

    public function update(Request $request, $id)
    {
        $tipoPrenda = TipoPrenda::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'estado' => 'required|boolean',
        ]);

        $tipoPrenda->update($validated);

        return redirect()->route('tipo-prendas.index')
            ->with('success', 'Tipo de prenda actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $tipoPrenda = TipoPrenda::findOrFail($id);
        $tipoPrenda->delete();

        return redirect()->route('tipo-prendas.index')
            ->with('success', 'Tipo de prenda eliminado exitosamente.');
    }
}
