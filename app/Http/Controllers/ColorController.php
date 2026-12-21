<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colores = Color::orderBy('id')->get();

        return view('colores.listado', compact('colores'));
    }

    public function create()
    {
        return view('colores.formulario');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'codigo_hex' => ['nullable', 'string', 'regex:/^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/'],
            'estado' => 'required|boolean',
        ], [
            'codigo_hex.regex' => 'El código debe ser un color hexadecimal válido (ej. #FFAA00).',
        ]);

        Color::create($validated);

        return redirect()->route('colores.index')
            ->with('success', 'Color creado exitosamente.');
    }

    public function show($id)
    {
        $color = Color::findOrFail($id);

        return view('colores.show', compact('color'));
    }

    public function edit($id)
    {
        $color = Color::findOrFail($id);

        return view('colores.edit', compact('color'));
    }

    public function update(Request $request, $id)
    {
        $color = Color::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'codigo_hex' => ['nullable', 'string', 'regex:/^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/'],
            'estado' => 'required|boolean',
        ], [
            'codigo_hex.regex' => 'El código debe ser un color hexadecimal válido (ej. #FFAA00).',
        ]);

        $color->update($validated);

        return redirect()->route('colores.index')
            ->with('success', 'Color actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $color = Color::findOrFail($id);
        $color->delete();

        return redirect()->route('colores.index')
            ->with('success', 'Color eliminado exitosamente.');
    }
}
