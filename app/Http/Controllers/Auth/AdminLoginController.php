<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    /**
     * Mostrar formulario de login. Si ya hay sesión activa, ir al inicio.
     */
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('inicio');
        }

        return view('login');
    }

    /**
     * Procesar el login manual.
     */
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Administrador::where('usuario', $request->usuario)->first();

        if (!$admin) {
            return back()->withErrors([
                'usuario' => 'El usuario no existe en el sistema.'
            ])->onlyInput('usuario');
        }

        if (!$admin->estado) {
            return back()->withErrors([
                'estado' => 'Esta cuenta está desactivada. Contacta al administrador.'
            ])->onlyInput('usuario');
        }

        // El proveedor Eloquent mapea 'password' a la columna 'contraseña' mediante getAuthPassword().
        $credenciales = [
            'usuario' => $request->usuario,
            'password' => $request->password,
            'estado' => 1,
        ];

        if (Auth::guard('admin')->attempt($credenciales, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/inicio')
                ->with('success', '¡Bienvenido ' . $admin->nombre_completo . '!');
        }

        return back()->withErrors([
            'password' => 'La contraseña proporcionada es incorrecta.'
        ])->onlyInput('usuario');
    }

    /**
     * Cerrar sesión.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
