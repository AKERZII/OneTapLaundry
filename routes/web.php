<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\TipoPrendaController;
use App\Http\Controllers\TipoServicioController;
use App\Http\Controllers\InicioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// RUTAS PÚBLICAS
// ============================================

// Ruta principal - redirige al login
Route::get('/', function () {
    return redirect('/login');
});

// ============================================
// LOGIN CON GOOGLE OAUTH (PRINCIPAL)
// ============================================

// Página de login con Google como opción principal
Route::get('/login', function () {
    return view('login-google-only');
})->name('login');

// Redirigir a Google
Route::get('/auth/google', function () {
    session()->put('oauth_state', Str::random(32));
    
    return Socialite::driver('google')
        ->with([
            'prompt' => 'select_account consent',
            'access_type' => 'offline',
            'hd' => '*',
        ])
        ->redirect();
})->name('google.redirect');

// Callback de Google
Route::get('/auth/google/callback', function () {
    // Verificar que tenemos un código
    if (!request()->has('code')) {
        \Log::error('Google callback sin código. Parámetros:', request()->all());
        return redirect('/login')->with('error', 'Error: Google no proporcionó un código de autorización.');
    }
    
    try {
        // 1. Obtener usuario de Google
        $googleUser = Socialite::driver('google')->user();
        
        // 2. Buscar o crear usuario localmente
        $user = User::where('email', $googleUser->getEmail())->first();
        
        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => bcrypt(Str::random(16)), // Password aleatorio
            ]);
            \Log::info('Nuevo usuario creado:', ['email' => $user->email]);
        } else {
            // Actualizar datos si el usuario ya existe
            $user->update([
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }
        
        // 3. Iniciar sesión
        Auth::login($user, true);
        
        // 4. Redirigir al dashboard
        return redirect('/inicio')->with('success', '¡Bienvenido ' . $user->name . '!');
        
    } catch (\Exception $e) {
        \Log::error('Error en Google callback: ' . $e->getMessage());
        
        $errorMessage = 'Error en autenticación con Google: ';
        
        if (str_contains($e->getMessage(), 'invalid_grant')) {
            $errorMessage .= 'El código de autorización es inválido o expiró.';
        } elseif (str_contains($e->getMessage(), 'redirect_uri_mismatch')) {
            $errorMessage .= 'Error de configuración en Google Cloud Console.';
        } else {
            $errorMessage .= $e->getMessage();
        }
        
        return redirect('/login')->with('error', $errorMessage);
    }
})->name('google.callback');

// ============================================
// LOGIN TRADICIONAL (RESPALDO/ALTERNATIVO)
// ============================================

// Página de login tradicional (accesible desde la principal)
Route::get('/login/tradicional', function () {
    return view('login-simple');
})->name('login.tradicional');

// Procesar login con email/password
Route::post('/login/tradicional', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, request('remember'))) {
        request()->session()->regenerate();
        return redirect('/inicio')->with('success', '¡Bienvenido ' . Auth::user()->name . '!');
    }

    return back()->withErrors([
        'email' => 'Credenciales incorrectas.',
    ])->onlyInput('email');
})->name('login.tradicional.submit');

// Registro rápido para desarrollo
Route::get('/registro-rapido', function () {
    return view('registro-rapido');
})->name('registro.rapido');

Route::post('/registro-rapido', function () {
    $data = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => bcrypt($data['password']),
        'google_id' => null,
        'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($data['name']) . '&background=random',
    ]);

    Auth::login($user);

    return redirect('/inicio')->with('success', '¡Cuenta creada exitosamente! ¡Bienvenido ' . $user->name . '!');
})->name('registro.rapido.submit');

// ============================================
// RUTAS PROTEGIDAS (REQUIEREN AUTENTICACIÓN)
// ============================================

Route::middleware(['auth'])->group(function () {
    
    // ============================================
    // DASHBOARD / INICIO PRINCIPAL
    // ============================================
    
    Route::get('/inicio', function () {
        // Datos REALES del sistema
        $estadisticas = [
            'clientes_total' => class_exists('\App\Models\Cliente') ? \App\Models\Cliente::count() : 0,
            'productos_total' => class_exists('\App\Models\Producto') ? \App\Models\Producto::count() : 0,
            'pedidos_total' => 0, // Cambiar cuando tengas modelo Pedido
            'administradores_total' => User::count(),
        ];
        
        // Clientes recientes (últimos 5) - USANDO 'id' en lugar de 'created_at'
        $clientes_recientes = class_exists('\App\Models\Cliente') ? 
            \App\Models\Cliente::orderBy('id', 'desc')->take(5)->get() : 
            collect([]);
        
        // Productos activos
        $productos_populares = class_exists('\App\Models\Producto') ? 
            \App\Models\Producto::where('estado', true)->take(6)->get() : 
            collect([]);
        
        return view('inicio', [
            'user' => Auth::user(),
            'estadisticas' => $estadisticas,
            'clientes_recientes' => $clientes_recientes,
            'productos_populares' => $productos_populares,
        ]);
    })->name('inicio');
    
    // Dashboard alternativo
    Route::get('/dashboard', function () {
        return redirect('/inicio');
    })->name('dashboard');
    
    // ============================================
    // RUTA DEL MAPA - ¡AGREGADA!
    // ============================================
    
    Route::get('/mapa', function () {
        return view('mapa');
    })->name('mapa');
    
    // ============================================
    // RUTAS DE PERFIL
    // ============================================
    
    Route::get('/perfil', function() {
        return view('perfil', ['user' => Auth::user()]);
    })->name('perfil');
    
    Route::post('/perfil/actualizar', function() {
        $user = Auth::user();
        
        $data = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        
        $user->update($data);
        
        return back()->with('success', 'Perfil actualizado correctamente.');
    })->name('perfil.update');
    
    Route::get('/configuracion', function() {
        return view('configuracion', ['user' => Auth::user()]);
    })->name('configuracion');
    
    // ============================================
    // RUTAS DE ADMINISTRACIÓN (CRUD)
    // ============================================
    
    // ADMINISTRADORES
    Route::resource('administradores', AdministradorController::class)->except(['show']);
    Route::get('administradores/listado', [AdministradorController::class, 'index'])->name('administradores.index');
    Route::get('administradores/formulario', [AdministradorController::class, 'create'])->name('administradores.create');
    
    // CLIENTES
    Route::resource('clientes', ClienteController::class)->except(['show']);
    Route::get('clientes/listado', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('clientes/formulario', [ClienteController::class, 'create'])->name('clientes.create');
    
    // PRODUCTOS
    Route::resource('productos', ProductoController::class)->except(['show']);
    Route::get('productos/listado', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('productos/formulario', [ProductoController::class, 'create'])->name('productos.create');
    
    // CATEGORÍAS
    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::get('categorias/listado', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::get('categorias/formulario', [CategoriaController::class, 'create'])->name('categorias.create');
    
    // COLORES
    Route::resource('colores', ColorController::class)->except(['show']);
    Route::get('colores/listado', [ColorController::class, 'index'])->name('colores.index');
    Route::get('colores/formulario', [ColorController::class, 'create'])->name('colores.create');
    
    // TIPOS DE PRENDA
    Route::resource('tipo-prendas', TipoPrendaController::class)->except(['show']);
    Route::get('tipo-prendas/listado', [TipoPrendaController::class, 'index'])->name('tipo-prendas.index');
    Route::get('tipo-prendas/formulario', [TipoPrendaController::class, 'create'])->name('tipo-prendas.create');
    
    // TIPOS DE SERVICIO
    Route::resource('tipo-servicios', TipoServicioController::class)->except(['show']);
    Route::get('tipo-servicios/listado', [TipoServicioController::class, 'index'])->name('tipo-servicios.index');
    Route::get('tipo-servicios/formulario', [TipoServicioController::class, 'create'])->name('tipo-servicios.create');
    
    // ============================================
    // NAVEGACIÓN COMPATIBLE
    // ============================================
    
    Route::get('/productos/listado', [ProductoController::class, 'index'])->name('productos.listado');
    Route::get('/clientes/listado', [ClienteController::class, 'index'])->name('clientes.listado');
    Route::get('/administradores/listado', [AdministradorController::class, 'index'])->name('administradores.listado');
    Route::get('/categorias/listado', [CategoriaController::class, 'index'])->name('categorias.listado');
    Route::get('/tipo-prendas/listado', [TipoPrendaController::class, 'index'])->name('tipo-prendas.listado');
    Route::get('/tipo-servicios/listado', [TipoServicioController::class, 'index'])->name('tipo-servicios.listado');
    Route::get('/colores/listado', [ColorController::class, 'index'])->name('colores.listado');
    
    // ============================================
    // LOGOUT
    // ============================================
    
    Route::post('/logout', function() {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    })->name('logout');
});

// ============================================
// RUTAS PÚBLICAS ADICIONALES
// ============================================

Route::view('principal', 'layouts.inicio')->name('principal');
Route::view('servicios', 'layouts.servicios')->name('servicios');

// ============================================
// RUTAS DE DIAGNÓSTICO Y UTILIDAD
// ============================================

// Verificar configuración OAuth
Route::get('/debug/oauth', function () {
    return response()->json([
        'google_config' => [
            'client_id' => config('services.google.client_id'),
            'redirect' => config('services.google.redirect'),
            'match' => config('services.google.redirect') === env('GOOGLE_REDIRECT_URL'),
        ],
        'session' => [
            'id' => session()->getId(),
            'data' => session()->all(),
        ],
        'auth' => [
            'check' => Auth::check(),
            'user' => Auth::check() ? Auth::user()->email : null,
        ],
        'app' => [
            'url' => config('app.url'),
            'env' => config('app.env'),
        ]
    ]);
})->name('debug.oauth');

// Crear usuario de prueba para Google OAuth fallback
Route::get('/debug/create-test-user', function () {
    // Solo para pruebas
    $user = User::firstOrCreate(
        ['email' => 'test@gmail.com'],
        [
            'name' => 'Test User',
            'google_id' => 'test-google-id-123',
            'avatar' => 'https://ui-avatars.com/api/?name=Test+User',
            'password' => bcrypt('password123'),
        ]
    );
    
    Auth::login($user);
    
    return redirect('/inicio')->with('success', 'Usuario de prueba creado y logueado.');
})->name('debug.test-user');

// Crear usuario admin por defecto (para desarrollo)
Route::get('/crear-admin', function() {
    // Verificar si ya existe un admin
    if (User::where('email', 'admin@tintoreria.com')->exists()) {
        return redirect('/login/tradicional')->with('info', 'El usuario admin ya existe. Usa: admin@tintoreria.com / password123');
    }
    
    $admin = User::create([
        'name' => 'Administrador',
        'email' => 'admin@tintoreria.com',
        'password' => bcrypt('password123'),
        'avatar' => 'https://ui-avatars.com/api/?name=Administrador&background=0D8ABC&color=fff',
    ]);
    
    return redirect('/login/tradicional')->with('success', 'Usuario admin creado. Email: admin@tintoreria.com, Password: password123');
})->name('crear.admin');

// Test simple del sistema
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Sistema de Tintorería funcionando correctamente',
        'usuario_autenticado' => Auth::check() ? 'Sí' : 'No',
        'usuario' => Auth::check() ? Auth::user()->only(['id', 'name', 'email', 'google_id']) : null,
        'database' => [
            'usuarios' => User::count(),
            'clientes' => class_exists('\App\Models\Cliente') ? \App\Models\Cliente::count() : 0,
            'productos' => class_exists('\App\Models\Producto') ? \App\Models\Producto::count() : 0,
        ],
        'oauth_google' => [
            'configurado' => !empty(config('services.google.client_id')),
            'client_id' => config('services.google.client_id') ? '✅ Configurado' : '❌ No configurado',
            'redirect' => config('services.google.redirect'),
        ]
    ]);
})->name('test');

// ============================================
// RUTA FALLBACK
// ============================================

Route::fallback(function() {
    if (Auth::check()) {
        return redirect('/inicio');
    }
    return redirect('/login');
});