<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\TipoPrenda;
use App\Models\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'tipoPrenda', 'tipoServicio'])->orderBy('id')->get();

        return view('productos.listado', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $tipoPrendas = TipoPrenda::orderBy('nombre')->get();
        $tipoServicios = TipoServicio::orderBy('nombre')->get();

        return view('productos.formulario', compact('categorias', 'tipoPrendas', 'tipoServicios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'tipo_prenda_id' => 'required|exists:tipo_prendas,id',
            'tipo_servicio_id' => 'nullable|exists:tipos_servicio,id',
            'existencia' => 'required|integer|min:0',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|in:0,1',
            'imagenes' => 'required|array|min:3|max:3',
            'imagenes.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'imagenes.required' => 'Debes subir exactamente 3 imágenes del producto.',
            'imagenes.min' => 'Debes subir exactamente 3 imágenes del producto.',
            'imagenes.max' => 'Debes subir exactamente 3 imágenes del producto.',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'precio' => $validated['precio'],
            'categoria_id' => $validated['categoria_id'],
            'tipo_prenda_id' => $validated['tipo_prenda_id'],
            'tipo_servicio_id' => $validated['tipo_servicio_id'] ?? null,
            'existencia' => $validated['existencia'],
            'descuento' => $validated['descuento'] ?? 0,
            'estado' => $validated['estado'],
        ];

        // Guardar las imágenes en la columna 'imagen' (JSON)
        if ($request->hasFile('imagenes')) {
            $imagenesPaths = [];
            foreach ($request->file('imagenes') as $imagen) {
                $imagenesPaths[] = $imagen->store('productos', 'public');
            }
            $data['imagen'] = $imagenesPaths;
        }

        Producto::create($data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function show(Producto $producto)
    {
        $producto->load(['categoria', 'tipoPrenda', 'tipoServicio']);

        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $tipoPrendas = TipoPrenda::orderBy('nombre')->get();
        $tipoServicios = TipoServicio::orderBy('nombre')->get();

        return view('productos.edit', compact('producto', 'categorias', 'tipoPrendas', 'tipoServicios'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'tipo_prenda_id' => 'required|exists:tipo_prendas,id',
            'tipo_servicio_id' => 'nullable|exists:tipos_servicio,id',
            'existencia' => 'required|integer|min:0',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|in:0,1',
            'imagenes' => 'nullable|array|max:3',
            'imagenes.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'reemplazar_imagenes' => 'nullable|boolean',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'precio' => $validated['precio'],
            'categoria_id' => $validated['categoria_id'],
            'tipo_prenda_id' => $validated['tipo_prenda_id'],
            'tipo_servicio_id' => $validated['tipo_servicio_id'] ?? null,
            'existencia' => $validated['existencia'],
            'descuento' => $validated['descuento'] ?? 0,
            'estado' => $validated['estado'],
        ];

        // Procesar nuevas imágenes
        if ($request->hasFile('imagenes')) {
            if ($request->boolean('reemplazar_imagenes') || empty($producto->imagen)) {
                // Eliminar imágenes antiguas
                $this->eliminarImagenes($producto->imagen);

                $imagenesPaths = [];
                foreach ($request->file('imagenes') as $imagen) {
                    $imagenesPaths[] = $imagen->store('productos', 'public');
                }
                $data['imagen'] = $imagenesPaths;
            } else {
                // Mantener imágenes existentes y agregar nuevas (hasta 3)
                $imagenesPaths = $producto->imagen ?? [];

                foreach ($request->file('imagenes') as $imagen) {
                    if (count($imagenesPaths) >= 3) {
                        break;
                    }
                    $imagenesPaths[] = $imagen->store('productos', 'public');
                }

                // Si ya había 3 imágenes y se subieron archivos extra, no se almacenan.
                $data['imagen'] = $imagenesPaths;
            }
        }

        $producto->update($data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Producto $producto)
    {
        $this->eliminarImagenes($producto->imagen);

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }

    /**
     * Elimina del disco público una o varias rutas de imágenes.
     */
    private function eliminarImagenes($imagenes): void
    {
        if (empty($imagenes) || !is_array($imagenes)) {
            return;
        }

        foreach ($imagenes as $imagen) {
            if ($imagen && Storage::disk('public')->exists($imagen)) {
                Storage::disk('public')->delete($imagen);
            }
        }
    }
}
