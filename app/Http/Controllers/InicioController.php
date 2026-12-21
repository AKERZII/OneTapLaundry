<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Administrador;
use Illuminate\Support\Facades\Auth;

class InicioController extends Controller
{
    public function index()
    {
        $totalClientes = Cliente::count();
        $totalProductos = Producto::count();
        $totalCategorias = Categoria::count();
        $totalAdministradores = Administrador::count();

        // Obtener administrador autenticado
        $adminAutenticado = Auth::guard('admin')->user();

        $clientesRecientes = Cliente::orderBy('id', 'desc')->take(5)->get();
        $productosRecientes = Producto::orderBy('id', 'desc')->take(3)->get();

        return view('inicio', compact(
            'totalClientes',
            'totalProductos',
            'totalCategorias',
            'totalAdministradores',
            'clientesRecientes',
            'productosRecientes',
            'adminAutenticado'  // ← Pasar a la vista
        ));
    }

    public function mapa()
    {
        return view('mapa');
    }
}