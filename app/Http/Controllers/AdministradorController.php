<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdministradorController extends Controller
{
    /**
     * LISTADO - Muestra todos los administradores
     */
    public function index()
    {
        $administradores = Administrador::orderBy('id')->get();

        return view('administradores.listado', compact('administradores'));
    }

    /**
     * FORMULARIO CREAR - Muestra el formulario para nuevo administrador
     */
    public function create()
    {
        return view('administradores.formulario');
    }

    /**
     * GUARDAR - Procesa el formulario de creación
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:administradores,correo',
            'usuario' => 'required|string|max:50|unique:administradores,usuario',
            'contraseña' => 'required|string|min:8',
            'confirmar_contraseña' => 'required|same:contraseña',
            'rol' => 'required|string|max:50',
            'estado' => 'required|in:0,1',
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'confirmar_contraseña.same' => 'Las contraseñas no coinciden.',
            'imagen.required' => 'La foto del administrador es obligatoria.',
        ]);

        $data = [
            'nombres' => $validated['nombres'],
            'apellidos' => $validated['apellidos'],
            'correo' => $validated['correo'],
            'usuario' => $validated['usuario'],
            'contraseña' => Hash::make($validated['contraseña']),
            'rol' => $validated['rol'],
            'estado' => $validated['estado'],
        ];

        // Guardar imagen en columna 'avatar'
        if ($request->hasFile('imagen')) {
            $data['avatar'] = $request->file('imagen')->store('administradores', 'public');
        }

        Administrador::create($data);

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador creado exitosamente.');
    }

    /**
     * DETALLE - Muestra la información de un administrador específico
     */
    public function show(Administrador $administrador)
    {
        return view('administradores.show', compact('administrador'));
    }

    /**
     * EDITAR - Muestra el formulario de edición
     */
    public function edit(Administrador $administrador)
    {
        return view('administradores.edit', compact('administrador'));
    }

    /**
     * ACTUALIZAR - Procesa el formulario de edición
     */
    public function update(Request $request, Administrador $administrador)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:administradores,correo,' . $administrador->id,
            'usuario' => 'required|string|max:50|unique:administradores,usuario,' . $administrador->id,
            'contraseña' => 'nullable|string|min:8',
            'confirmar_contraseña' => 'nullable|required_with:contraseña|same:contraseña',
            'rol' => 'required|string|max:50',
            'estado' => 'required|in:0,1',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'confirmar_contraseña.same' => 'Las contraseñas no coinciden.',
        ]);

        $data = [
            'nombres' => $validated['nombres'],
            'apellidos' => $validated['apellidos'],
            'correo' => $validated['correo'],
            'usuario' => $validated['usuario'],
            'rol' => $validated['rol'],
            'estado' => $validated['estado'],
        ];

        // Solo hashear la contraseña si se proporcionó una nueva
        if ($request->filled('contraseña')) {
            $data['contraseña'] = Hash::make($validated['contraseña']);
        }

        // Procesar nueva imagen si se subió
        if ($request->hasFile('imagen')) {
            if ($administrador->avatar && Storage::disk('public')->exists($administrador->avatar)) {
                Storage::disk('public')->delete($administrador->avatar);
            }

            $data['avatar'] = $request->file('imagen')->store('administradores', 'public');
        }

        $administrador->update($data);

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador actualizado exitosamente.');
    }

    /**
     * ELIMINAR - Solo un administrador MASTER puede eliminar cuentas
     */
    public function destroy(Administrador $administrador)
    {
        $actual = Auth::guard('admin')->user();

        if (!$actual || !$actual->esMaster()) {
            abort(403, 'Solo un administrador MASTER puede eliminar administradores.');
        }

        if ($actual->id === $administrador->id) {
            return redirect()->route('administradores.index')
                ->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        if ($administrador->esMaster() && Administrador::all()->filter->esMaster()->count() <= 1) {
            return redirect()->route('administradores.index')
                ->with('error', 'No se puede eliminar al último administrador MASTER.');
        }

        if ($administrador->avatar && Storage::disk('public')->exists($administrador->avatar)) {
            Storage::disk('public')->delete($administrador->avatar);
        }

        $administrador->delete();

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador eliminado exitosamente.');
    }
}
