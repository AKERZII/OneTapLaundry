<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\TipoPrenda;
use App\Models\TipoServicio;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;

class ProductoController extends Controller
{
    use ImageUploadTrait;

    const TABLE_NAME = 'productos';

    public function index()
    {
        $productos = Producto::with(['categoria', 'tipoPrenda', 'tipoServicio'])->get();
        return view('productos.listado', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 1)->orderBy('nombre')->get();
        $tipoPrendas = TipoPrenda::where('estado', 1)->orderBy('nombre')->get();
        $tipoServicios = TipoServicio::where('estado', 1)->orderBy('nombre')->get();
        
        return view('productos.formulario', compact('categorias', 'tipoPrendas', 'tipoServicios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'tipo_prenda_id' => 'required|exists:tipo_prendas,id',
            'tipo_servicio_id' => 'nullable|exists:tipos_servicio,id',
            'precio' => 'required|numeric|min:0',
            'existencia' => 'required|integer|min:0',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|boolean',
            'imagen1' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'imagen2' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'imagen3' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'imagen1.required' => 'La imagen principal es obligatoria',
            'imagen2.required' => 'La segunda imagen es obligatoria',
            'imagen3.required' => 'La tercera imagen es obligatoria',
            'imagen1.image' => 'El archivo debe ser una imagen',
            'imagen2.image' => 'El archivo debe ser una imagen',
            'imagen3.image' => 'El archivo debe ser una imagen',
        ]);

        $producto = Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'categoria_id' => $request->categoria_id,
            'tipo_prenda_id' => $request->tipo_prenda_id,
            'tipo_servicio_id' => $request->tipo_servicio_id,
            'precio' => $request->precio,
            'existencia' => $request->existencia,
            'descuento' => $request->descuento ?? 0,
            'estado' => $request->estado
        ]);

        if ($request->hasFile('imagen1')) {
            $path = $this->uploadImage($request->file('imagen1'), self::TABLE_NAME, $producto->id, '1');
            $producto->imagen1 = $path;
        }
        
        if ($request->hasFile('imagen2')) {
            $path = $this->uploadImage($request->file('imagen2'), self::TABLE_NAME, $producto->id, '2');
            $producto->imagen2 = $path;
        }
        
        if ($request->hasFile('imagen3')) {
            $path = $this->uploadImage($request->file('imagen3'), self::TABLE_NAME, $producto->id, '3');
            $producto->imagen3 = $path;
        }
        
        $producto->save();

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado exitosamente con 3 imágenes.');
    }

    public function show($id)
    {
        $producto = Producto::with(['categoria', 'tipoPrenda', 'tipoServicio'])->findOrFail($id);
        return view('productos.show', compact('producto'));
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::where('estado', 1)->orderBy('nombre')->get();
        $tipoPrendas = TipoPrenda::where('estado', 1)->orderBy('nombre')->get();
        $tipoServicios = TipoServicio::where('estado', 1)->orderBy('nombre')->get();
        
        return view('productos.edit', compact('producto', 'categorias', 'tipoPrendas', 'tipoServicios'));
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'tipo_prenda_id' => 'required|exists:tipo_prendas,id',
            'tipo_servicio_id' => 'nullable|exists:tipos_servicio,id',
            'precio' => 'required|numeric|min:0',
            'existencia' => 'required|integer|min:0',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|boolean',
            'imagen1' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'imagen2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'imagen3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'categoria_id' => $request->categoria_id,
            'tipo_prenda_id' => $request->tipo_prenda_id,
            'tipo_servicio_id' => $request->tipo_servicio_id,
            'precio' => $request->precio,
            'existencia' => $request->existencia,
            'descuento' => $request->descuento ?? 0,
            'estado' => $request->estado
        ]);

        if ($request->hasFile('imagen1')) {
            $path = $this->updateImage($request->file('imagen1'), $producto->imagen1, self::TABLE_NAME, $producto->id, '1');
            $producto->imagen1 = $path;
        }
        
        if ($request->hasFile('imagen2')) {
            $path = $this->updateImage($request->file('imagen2'), $producto->imagen2, self::TABLE_NAME, $producto->id, '2');
            $producto->imagen2 = $path;
        }
        
        if ($request->hasFile('imagen3')) {
            $path = $this->updateImage($request->file('imagen3'), $producto->imagen3, self::TABLE_NAME, $producto->id, '3');
            $producto->imagen3 = $path;
        }
        
        $producto->save();

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        
        $this->deleteImage($producto->imagen1);
        $this->deleteImage($producto->imagen2);
        $this->deleteImage($producto->imagen3);
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}