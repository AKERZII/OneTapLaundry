<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Administrador;
use Illuminate\Support\Facades\Auth;

class InicioController extends Controller
{
    public function index()
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Obtener estadísticas
        $estadisticas = [
            'clientes_total' => Cliente::count(),
            'productos_total' => Producto::count(),
            'pedidos_total' => 0, // Puedes cambiar esto si tienes un modelo Pedido
            'administradores_total' => Administrador::count(),
        ];
        
        // Obtener clientes recientes (últimos 6)
        $clientes_recientes = Cliente::latest()->take(6)->get();
        
        // Obtener productos populares (últimos 6 productos activos)
        $productos_populares = Producto::where('estado', true)
            ->latest()
            ->take(6)
            ->get();
        
        return view('inicio', compact('estadisticas', 'clientes_recientes', 'productos_populares'));
    }
    
    public function mapa()
    {
        return view('mapa');
    }
}