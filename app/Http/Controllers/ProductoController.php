<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\TipoPrenda;
use App\Models\TipoServicio;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::with(['categoria', 'tipoPrenda', 'tipoServicio'])->get();
        return view('productos.listado', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::where('estado', 1)->get();
        $tipoPrendas = TipoPrenda::where('estado', 1)->get();
        $tipoServicios = TipoServicio::where('estado', 1)->get();
        
        return view('productos.formulario', compact('categorias', 'tipoPrendas', 'tipoServicios'));
    }

    /**
     * Store a newly created resource in storage.
     */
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
            'estado' => 'required|boolean'
        ]);

        Producto::create($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::where('estado', 1)->get();
        $tipoPrendas = TipoPrenda::where('estado', 1)->get();
        $tipoServicios = TipoServicio::where('estado', 1)->get();
        
        return view('productos.edit', compact('producto', 'categorias', 'tipoPrendas', 'tipoServicios'));
    }

    /**
     * Update the specified resource in storage.
     */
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
            'estado' => 'required|boolean'
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}