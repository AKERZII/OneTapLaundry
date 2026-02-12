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
    
    <!-- Header -->
    <header class="fixed w-full z-50 top-0 start-0 bg-white dark:bg-gray-900 shadow-sm">
        <!-- Top Bar -->
        <nav class="bg-blue-600 dark:bg-blue-800">
            <div class="flex flex-wrap justify-between items-center mx-auto max-w-7xl px-4 py-2">
                <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-6" alt="Logo Tintorería" />
                    <span class="self-center text-lg font-semibold text-white whitespace-nowrap">Tintorería Profesional</span>
                </a>
                <div class="flex items-center space-x-6 rtl:space-x-reverse">
                    <a href="tel:3327851419" class="text-sm text-blue-100 hover:text-white flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                        (332) 785-1419
                    </a>
                    <a href="/inicio-sesion" class="text-sm font-medium bg-white text-blue-600 hover:bg-blue-50 px-4 py-1.5 rounded-md transition-colors">
                        Iniciar Sesión
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Main Navigation -->
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl px-4 py-3 mx-auto">
                <div class="flex items-center justify-between">
                    <ul class="flex flex-row font-medium space-x-8 text-sm">
                        <li>
                            <a href="/" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200 py-2 inline-block {{ request()->is('inicio') ? 'text-blue-600 dark:text-blue-400 font-semibold' : '' }}">
                                Inicio
                            </a>
                        </li>
                        <li>
                            <a href="/productos/listado" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200 py-2 inline-block {{ request()->is('servicio') ? 'text-blue-600 dark:text-blue-400 font-semibold' : '' }}">
                                Productos
                            </a>
                        </li>
                        <li>
                            <a href="/clientes/listado" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200 py-2 inline-block {{ request()->is('cliente') ? 'text-blue-600 dark:text-blue-400 font-semibold' : '' }}">
                                Clientes
                            </a>
                        </li>
                        <li>
                            <a href="/administradores/listado" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200 py-2 inline-block {{ request()->is('administrador') ? 'text-blue-600 dark:text-blue-400 font-semibold' : '' }}">
                                Administradores
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="pt-24 min-h-screen">
        @yield('contenido')
    </main>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.2.1/dist/flowbite.min.js"></script>
</body>
</html>