<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialiteController extends Controller
{
    /**
     * Redirigir al usuario a Google para autenticación.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Manejar el callback de Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (InvalidStateException $e) {
            // Reintento tolerante a problemas de estado/cookies en local.
            try {
                $googleUser = Socialite::driver('google')->stateless()->user();
            } catch (\Throwable $e) {
                report($e);

                return redirect()->route('login')
                    ->withErrors(['error' => 'No se pudo completar la autenticación con Google. Intenta nuevamente.']);
            }
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors(['error' => 'No se pudo conectar con Google. Verifica la configuración e intenta nuevamente.']);
        }

        // Verificar que obtuvimos el usuario y su correo
        if (!$googleUser || !$googleUser->email) {
            return redirect()->route('login')
                ->withErrors(['error' => 'No se pudo obtener la información de Google.']);
        }

        // Buscar si el correo existe en la tabla de administradores
        $admin = Administrador::where('correo', $googleUser->email)->first();

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Este correo no está registrado como administrador.']);
        }

        if (!$admin->estado) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Esta cuenta de administrador está desactivada.']);
        }

        // Evitar que una misma cuenta de Google quede vinculada a dos administradores
        $googleIdEnUso = Administrador::where('google_id', $googleUser->id)
            ->where('id', '!=', $admin->id)
            ->exists();

        if ($googleIdEnUso) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Esta cuenta de Google ya está vinculada a otro administrador.']);
        }

        // Actualizar o guardar los datos de Google
        $admin->google_id = $googleUser->id;
        $admin->google_token = $googleUser->token;
        if (!empty($googleUser->refreshToken)) {
            $admin->google_refresh_token = $googleUser->refreshToken;
        }

        // Si no tiene avatar, usar el de Google
        if (!$admin->avatar && !empty($googleUser->avatar)) {
            $admin->avatar = $googleUser->avatar;
        }

        $admin->save();

        // Iniciar sesión manualmente en el guard 'admin'
        Auth::guard('admin')->login($admin, true);

        // Regenerar sesión para evitar fijación de sesión
        session()->regenerate();

        return redirect()->intended('/inicio')
            ->with('success', '¡Bienvenido ' . $admin->nombre_completo . '! Has iniciado sesión con Google.');
    }

    /**
     * Desvincular cuenta de Google (opcional).
     */
    public function unlinkGoogle(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors(['error' => 'No hay usuario autenticado.']);
        }

        $admin->google_id = null;
        $admin->google_token = null;
        $admin->google_refresh_token = null;
        $admin->save();

        return back()->with('success', 'Cuenta de Google desvinculada correctamente.');
    }
}
