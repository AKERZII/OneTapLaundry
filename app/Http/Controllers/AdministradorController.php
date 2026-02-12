<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $administradores = Administrador::all();
        return view('administradores.listado', compact('administradores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administradores.formulario');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|unique:administradores,correo|max:150',
            'usuario' => 'required|string|unique:administradores,usuario|max:50',
            'contraseña' => 'required|string|min:8',
            'confirmar_contraseña' => 'required|same:contraseña',
            'rol' => 'required|string|max:50',
            'estado' => 'required|in:0,1'
        ], [
            'correo.unique' => 'El correo electrónico ya está registrado.',
            'usuario.unique' => 'El nombre de usuario ya está en uso.',
            'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'confirmar_contraseña.same' => 'Las contraseñas no coinciden.',
            'estado.in' => 'El estado debe ser activo o inactivo.'
        ]);

        // Crear el administrador
        Administrador::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'usuario' => $request->usuario,
            'contraseña' => bcrypt($request->contraseña), // Encriptar la contraseña
            'rol' => $request->rol,
            'estado' => $request->estado
        ]);

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $administrador = Administrador::findOrFail($id);
        return view('administradores.show', compact('administrador'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $administrador = Administrador::findOrFail($id);
        return view('administradores.edit', compact('administrador'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $administrador = Administrador::findOrFail($id);
        
        // Validar los datos
        $validatedData = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:administradores,correo,' . $administrador->id,
            'usuario' => 'required|string|max:50|unique:administradores,usuario,' . $administrador->id,
            'rol' => 'required|string|max:50',
            'estado' => 'required|in:0,1'
        ], [
            'correo.unique' => 'El correo electrónico ya está registrado.',
            'usuario.unique' => 'El nombre de usuario ya está en uso.',
            'estado.in' => 'El estado debe ser activo o inactivo.'
        ]);

        // Actualizar los datos básicos
        $administrador->update([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'usuario' => $request->usuario,
            'rol' => $request->rol,
            'estado' => $request->estado
        ]);

        // Actualizar contraseña si se proporcionó una nueva
        if ($request->filled('contraseña')) {
            $request->validate([
                'contraseña' => 'string|min:8',
                'confirmar_contraseña' => 'same:contraseña'
            ], [
                'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres.',
                'confirmar_contraseña.same' => 'Las contraseñas no coinciden.'
            ]);
            
            $administrador->update([
                'contraseña' => bcrypt($request->contraseña)
            ]);
        }

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $administrador = Administrador::findOrFail($id);
        $administrador->delete();

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador eliminado exitosamente.');
    }
}