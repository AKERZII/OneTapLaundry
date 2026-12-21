<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tintorería profesional - Cuidado especializado para tus prendas">
    <title>Tintorería Profesional - @yield('titulo', 'Inicio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

    <!-- Header - Solo se muestra si no está oculto -->
    @if(!isset($hideNavbar) || !$hideNavbar)
    <header class="fixed w-full z-50 top-0 start-0 bg-white dark:bg-gray-900 shadow-sm">
        <!-- Top Bar -->
        <nav class="bg-gradient-to-r from-amber-600 to-amber-700 dark:from-amber-700 dark:to-amber-800">
            <div class="flex flex-wrap justify-between items-center mx-auto max-w-7xl px-4 py-2">
                <a href="{{ route('inicio') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-6" alt="Logo Tintorería" />
                    <span class="self-center text-lg font-semibold text-white whitespace-nowrap">
                        Tintorería Profesional
                    </span>
                </a>
                <div class="flex items-center space-x-6 rtl:space-x-reverse">
                    <a href="tel:3327851419" class="text-sm text-amber-100 hover:text-white flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                        (332) 785-1419
                    </a>

                    @if(Auth::guard('admin')->check())
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-amber-100 hover:text-white flex items-center gap-1 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Cerrar Sesión
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Main Navigation -->
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl px-4 py-3 mx-auto">
                <div class="flex items-center justify-between">
                    <ul class="flex flex-row flex-wrap font-medium gap-x-8 gap-y-2 text-sm">
                        <li>
                            <a href="{{ route('inicio') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('inicio') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Inicio
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('productos.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('productos.*') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Productos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('clientes.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('clientes.*') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Clientes
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('administradores.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('administradores.*') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Administradores
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categorias.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('categorias.*') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Categorías
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('colores.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('colores.*') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Colores
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tipo-prendas.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('tipo-prendas.*') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                Tipos de prenda
                            </a>
                        </li>
                        <!-- Enlace al mapa -->
                        <li>
                            <a href="{{ route('mapa') }}" class="text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors duration-200 py-2 inline-block {{ request()->routeIs('mapa') ? 'text-amber-600 dark:text-amber-400 font-semibold' : '' }}">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Ubicación
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    @endif

    <!-- Main Content - Ajusta el padding si el navbar está oculto -->
    <main class="{{ isset($hideNavbar) && $hideNavbar ? 'min-h-screen' : 'pt-24 min-h-screen' }}">
        @yield('contenido')
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.2.1/dist/flowbite.min.js"></script>
</body>
</html>