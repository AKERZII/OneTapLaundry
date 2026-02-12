<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Traits\ImageUploadTrait;

class AdministradorController extends Controller
{
    use ImageUploadTrait;

    const TABLE_NAME = 'administradores';

    /**
     * Listado de administradores
     */
    public function index()
    {
        $administradores = Administrador::all();
        return view('administradores.listado', compact('administradores'));
    }

    /**
     * Formulario de creación
     */
    public function create()
    {
        return view('administradores.formulario');
    }

    /**
     * Guardar nuevo administrador
     */
    public function store(Request $request)
    {
        // Validación
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|unique:administradores,correo|max:150',
            'usuario' => 'required|string|unique:administradores,usuario|max:50',
            'contraseña' => 'required|string|min:8',
            'confirmar_contraseña' => 'required|same:contraseña',
            'rol' => 'required|string|max:50',
            'estado' => 'required|in:0,1',
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'imagen.required' => 'La foto del administrador es obligatoria',
            'imagen.image' => 'El archivo debe ser una imagen',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o JPEG',
            'imagen.max' => 'La imagen no debe exceder 2MB',
            'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres',
            'confirmar_contraseña.same' => 'Las contraseñas no coinciden',
            'correo.unique' => 'Este correo ya está registrado',
            'usuario.unique' => 'Este usuario ya está en uso'
        ]);

        // Crear administrador
        $administrador = Administrador::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'usuario' => $request->usuario,
            'contraseña' => Hash::make($request->contraseña),
            'rol' => $request->rol,
            'estado' => $request->estado
        ]);

        // Subir imagen con formato: administradores_ID.jpg
        if ($request->hasFile('imagen')) {
            $path = $this->uploadImage(
                $request->file('imagen'),
                self::TABLE_NAME,
                $administrador->id
            );
            
            $administrador->update(['imagen' => $path]);
        }

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador creado exitosamente.');
    }

    /**
     * Ver detalle del administrador
     */
    public function show($id)
    {
        $administrador = Administrador::findOrFail($id);
        return view('administradores.show', compact('administrador'));
    }

    /**
     * Formulario de edición
     */
    public function edit($id)
    {
        $administrador = Administrador::findOrFail($id);
        return view('administradores.edit', compact('administrador'));
    }

    /**
     * Actualizar administrador
     */
    public function update(Request $request, $id)
    {
        $administrador = Administrador::findOrFail($id);
        
        // Validación
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:administradores,correo,' . $administrador->id,
            'usuario' => 'required|string|max:50|unique:administradores,usuario,' . $administrador->id,
            'rol' => 'required|string|max:50',
            'estado' => 'required|in:0,1',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Actualizar datos
        $administrador->update([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'usuario' => $request->usuario,
            'rol' => $request->rol,
            'estado' => $request->estado
        ]);

        // Actualizar contraseña si se proporciona
        if ($request->filled('contraseña')) {
            $request->validate([
                'contraseña' => 'string|min:8',
                'confirmar_contraseña' => 'same:contraseña'
            ]);
            
            $administrador->update([
                'contraseña' => Hash::make($request->contraseña)
            ]);
        }

        // Actualizar imagen si se proporciona
        if ($request->hasFile('imagen')) {
            $path = $this->updateImage(
                $request->file('imagen'),
                $administrador->imagen,
                self::TABLE_NAME,
                $administrador->id
            );
            
            $administrador->update(['imagen' => $path]);
        }

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador actualizado exitosamente.');
    }

    /**
     * Eliminar administrador
     */
    public function destroy($id)
    {
        $administrador = Administrador::findOrFail($id);
        
        // Eliminar imagen asociada
        $this->deleteImage($administrador->imagen);
        
        $administrador->delete();

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador eliminado exitosamente.');
    }
}  