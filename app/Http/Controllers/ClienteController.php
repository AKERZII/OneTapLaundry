<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class ClienteController extends Controller
{
    use ImageUploadTrait;

    const TABLE_NAME = 'clientes';

    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.listado', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.formulario');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|unique:clientes,correo|max:150',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'imagen.required' => 'La foto del cliente es obligatoria',
            'imagen.image' => 'El archivo debe ser una imagen',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o JPEG',
            'imagen.max' => 'La imagen no debe exceder 2MB'
        ]);

        $cliente = Cliente::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono
        ]);

        if ($request->hasFile('imagen')) {
            $path = $this->uploadImage(
                $request->file('imagen'),
                self::TABLE_NAME,
                $cliente->id
            );
            
            $cliente->update(['imagen' => $path]);
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado exitosamente con su foto.');
    }

    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.show', compact('cliente'));
    }

    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:clientes,correo,' . $cliente->id,
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $cliente->update([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono
        ]);

        if ($request->hasFile('imagen')) {
            $path = $this->updateImage(
                $request->file('imagen'),
                $cliente->imagen,
                self::TABLE_NAME,
                $cliente->id
            );
            
            $cliente->update(['imagen' => $path]);
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        
        $this->deleteImage($cliente->imagen);
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }
}