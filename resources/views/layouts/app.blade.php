<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="OneTapLaundry - Panel de gestión para tintorerías y lavanderías">
    <title>OneTapLaundry · @yield('titulo', 'Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=IBM+Plex+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="antialiased">

@if(!isset($hideNavbar) || !$hideNavbar)
    <div class="admin-topbar">
        <div class="admin-topbar-inner">
            <a href="{{ route('inicio') }}" class="admin-brand" aria-label="OneTapLaundry, inicio">
                <span class="admin-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3c3.5 4.1 6 7.2 6 10.2A6 6 0 0 1 6 13.2C6 10.2 8.5 7.1 12 3z"/>
                        <path d="M9.5 14.2c.4 1.3 1.4 2 2.7 2.1"/>
                    </svg>
                </span>
                OneTap<em>Laundry</em>
            </a>

            <div class="admin-topbar-right">
                <a href="tel:3327851419">332 785 1419</a>
                @if(Auth::guard('admin')->check())
                    <span>{{ Auth::guard('admin')->user()->nombre_completo ?? Auth::guard('admin')->user()->usuario }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit">Cerrar sesión</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <nav class="admin-nav" aria-label="Secciones del panel">
        <div class="admin-nav-inner">
            <a href="{{ route('inicio') }}" class="admin-nav-link {{ request()->routeIs('inicio') ? 'is-active' : '' }}">Inicio</a>
            <a href="{{ route('productos.index') }}" class="admin-nav-link {{ request()->routeIs('productos.*') ? 'is-active' : '' }}">Productos</a>
            <a href="{{ route('clientes.index') }}" class="admin-nav-link {{ request()->routeIs('clientes.*') ? 'is-active' : '' }}">Clientes</a>
            <a href="{{ route('administradores.index') }}" class="admin-nav-link {{ request()->routeIs('administradores.*') ? 'is-active' : '' }}">Administradores</a>
            <a href="{{ route('categorias.index') }}" class="admin-nav-link {{ request()->routeIs('categorias.*') ? 'is-active' : '' }}">Categorías</a>
            <a href="{{ route('colores.index') }}" class="admin-nav-link {{ request()->routeIs('colores.*') ? 'is-active' : '' }}">Colores</a>
            <a href="{{ route('tipo-prendas.index') }}" class="admin-nav-link {{ request()->routeIs('tipo-prendas.*') ? 'is-active' : '' }}">Tipos de prenda</a>
            <a href="{{ route('mapa') }}" class="admin-nav-link {{ request()->routeIs('mapa') ? 'is-active' : '' }}">Ubicación</a>
        </div>
    </nav>
@endif

<main>
    @yield('contenido')
</main>

</body>
</html>
