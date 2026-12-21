<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClienteController extends Controller
{
    /**
     * LISTADO - Muestra todos los clientes
     */
    public function index()
    {
        $clientes = Cliente::orderBy('id')->get();

        return view('clientes.listado', compact('clientes'));
    }

    /**
     * FORMULARIO CREAR
     */
    public function create()
    {
        return view('clientes.formulario');
    }

    /**
     * GUARDAR - Procesa el formulario de creación
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:clientes,correo',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'imagen.required' => 'La foto del cliente es obligatoria.',
        ]);

        $data = [
            'nombres' => $validated['nombres'],
            'apellidos' => $validated['apellidos'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'] ?? null,
            'direccion' => $validated['direccion'] ?? null,
        ];

        // Guardar imagen en la columna 'avatar'
        if ($request->hasFile('imagen')) {
            $data['avatar'] = $request->file('imagen')->store('clientes', 'public');
        }

        Cliente::create($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * DETALLE
     */
    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    /**
     * EDITAR
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * ACTUALIZAR
     */
    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:clientes,correo,' . $cliente->id,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nombres' => $validated['nombres'],
            'apellidos' => $validated['apellidos'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'] ?? null,
            'direccion' => $validated['direccion'] ?? null,
        ];

        // Procesar nueva imagen si se subió
        if ($request->hasFile('imagen')) {
            if ($cliente->avatar && Storage::disk('public')->exists($cliente->avatar)) {
                Storage::disk('public')->delete($cliente->avatar);
            }

            $data['avatar'] = $request->file('imagen')->store('clientes', 'public');
        }

        $cliente->update($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * ELIMINAR
     */
    public function destroy(Cliente $cliente)
    {
        if ($cliente->avatar && Storage::disk('public')->exists($cliente->avatar)) {
            Storage::disk('public')->delete($cliente->avatar);
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }
}
