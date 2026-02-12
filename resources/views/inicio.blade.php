@extends('layouts.app')

@section('titulo', 'Inicio - Tintorería Profesional')

@section('contenido')

<!-- Información del usuario autenticado -->
@auth
<section class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
    <div class="container mx-auto px-4 py-4">
        <div class="flex flex-wrap items-center justify-between">
            <div class="flex items-center space-x-4">
                @if(Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar }}" 
                         alt="Foto de perfil" 
                         class="w-10 h-10 rounded-full border-2 border-blue-500">
                @else
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Bienvenido, {{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">
                        Autenticado con: {{ Auth::user()->google_id ? 'Google' : 'Email' }}
                    </p>
                </div>
            </div>
            
            <div class="flex items-center space-x-3 mt-3 md:mt-0">
                <a href="{{ route('perfil') }}" 
                   class="px-4 py-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors duration-200 text-sm flex items-center">
                    <i class="fas fa-user mr-2"></i> Mi Perfil
                </a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 transition-colors duration-200 text-sm flex items-center">
                        <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
        
        @if(session('success'))
            <div class="mt-3 p-3 bg-green-100 text-green-700 rounded-lg border border-green-200 animate-fade-in">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="mt-3 p-3 bg-red-100 text-red-700 rounded-lg border border-red-200 animate-fade-in">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>
</section>
@endauth

<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 dark:from-gray-800 dark:to-gray-900 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6 animate-fade-in">
            @auth
                ¡Hola {{ Auth::user()->name }}!
            @else
                Bienvenido a Tintorería Profesional
            @endauth
        </h1>
        <p class="text-xl mb-8 max-w-3xl mx-auto">
            @auth
                Gestión integral para tintorerías. Administra clientes, productos, pedidos y más desde un solo lugar.
            @else
                Sistema de gestión integral para tintorerías. 
                <a href="{{ route('login') }}" class="underline hover:text-blue-200">Inicia sesión</a> 
                para acceder a todas las funcionalidades.
            @endauth
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            @auth
                <a href="{{ route('clientes.index') }}" 
                   class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                    <i class="fas fa-users mr-2"></i> Ver Clientes
                </a>
                <a href="{{ route('productos.index') }}" 
                   class="bg-white text-purple-600 hover:bg-purple-50 px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                    <i class="fas fa-tshirt mr-2"></i> Ver Productos
                </a>
                <a href="{{ route('administradores.index') }}" 
                   class="bg-white text-green-600 hover:bg-green-50 px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                    <i class="fas fa-user-cog mr-2"></i> Administradores
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                    <i class="fab fa-google mr-2"></i> Iniciar con Google
                </a>
                <a href="{{ route('login') }}" 
                   class="bg-transparent border-2 border-white hover:bg-white hover:text-blue-600 px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
                </a>
                <a href="#features" 
                   class="bg-transparent border-2 border-white hover:bg-white hover:text-purple-600 px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg">
                    <i class="fas fa-info-circle mr-2"></i> Ver Características
                </a>
            @endauth
        </div>
    </div>
</section>

<!-- Características para usuarios no autenticados -->
@guest
<section id="features" class="py-12 bg-white dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-10 text-gray-800 dark:text-white">
            Características Principales
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Característica 1 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 dark:text-blue-300 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Gestión de Clientes</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Administra toda la información de tus clientes, historial de servicios y preferencias.
                </p>
            </div>
            
            <!-- Característica 2 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-tshirt text-purple-600 dark:text-purple-300 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Control de Productos</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Gestiona tu inventario, precios y disponibilidad de todos los productos y servicios.
                </p>
            </div>
            
            <!-- Característica 3 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-line text-green-600 dark:text-green-300 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Reportes y Análisis</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Genera reportes detallados y analiza el rendimiento de tu tintorería.
                </p>
            </div>
        </div>
        
        <!-- Llamada a la acción -->
        <div class="mt-12 text-center">
            <a href="{{ route('login') }}" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                <i class="fab fa-google mr-3"></i> Comenzar con Google
            </a>
        </div>
    </div>
</section>
@endguest

<!-- Estadísticas (solo para usuarios autenticados) -->
@auth
<section class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-10 text-gray-800 dark:text-white">
            Resumen del Sistema
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card Clientes -->
            <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-100 dark:bg-blue-900 mr-4">
                        <i class="fas fa-users text-blue-600 dark:text-blue-300 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $estadisticas['clientes_total'] ?? 0 }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300">Clientes Registrados</p>
                    </div>
                </div>
                <a href="{{ route('clientes.index') }}" class="mt-4 inline-flex items-center text-blue-600 dark:text-blue-400 hover:underline">
                    Ver todos <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Card Productos -->
            <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-purple-100 dark:bg-purple-900 mr-4">
                        <i class="fas fa-tshirt text-purple-600 dark:text-purple-300 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $estadisticas['productos_total'] ?? 0 }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300">Productos/Servicios</p>
                    </div>
                </div>
                <a href="{{ route('productos.index') }}" class="mt-4 inline-flex items-center text-purple-600 dark:text-purple-400 hover:underline">
                    Ver catálogo <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Card Pedidos -->
            <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-100 dark:bg-green-900 mr-4">
                        <i class="fas fa-clipboard-list text-green-600 dark:text-green-300 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $estadisticas['pedidos_total'] ?? 0 }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300">Pedidos Totales</p>
                    </div>
                </div>
                <span class="mt-4 inline-flex items-center text-gray-500 dark:text-gray-400">
                    <i class="fas fa-info-circle mr-2"></i> Próximamente
                </span>
            </div>

            <!-- Card Administradores -->
            <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-red-100 dark:bg-red-900 mr-4">
                        <i class="fas fa-user-cog text-red-600 dark:text-red-300 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $estadisticas['administradores_total'] ?? 0 }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300">Administradores</p>
                    </div>
                </div>
                <a href="{{ route('administradores.index') }}" class="mt-4 inline-flex items-center text-red-600 dark:text-red-400 hover:underline">
                    Gestionar <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Clientes Recientes -->
<section class="py-12 bg-white dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white">
                Clientes Recientes
            </h2>
            <a href="{{ route('clientes.create') }}" 
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-all duration-200 flex items-center hover:shadow-md">
                <i class="fas fa-plus mr-2"></i> Nuevo Cliente
            </a>
        </div>

        @if(isset($clientes_recientes) && $clientes_recientes->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($clientes_recientes as $cliente)
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 shadow hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-blue-600 dark:text-blue-300"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-gray-900 dark:text-white">
                                {{ $cliente->nombres ?? 'Cliente' }} {{ $cliente->apellidos ?? '' }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $cliente->correo ?? 'Sin email' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">
                        <p class="mb-1"><i class="fas fa-phone mr-2"></i> {{ $cliente->telefono ?? 'No registrado' }}</p>
                        <p class="truncate"><i class="fas fa-map-marker-alt mr-2"></i> {{ $cliente->direccion ?? 'Sin dirección' }}</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('clientes.edit', $cliente->id) }}" 
                           class="text-blue-600 dark:text-blue-400 hover:underline text-sm flex items-center">
                            <i class="fas fa-edit mr-1"></i> Editar cliente
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-users text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">
                    No hay clientes registrados aún
                </h3>
                <p class="text-gray-500 dark:text-gray-500 mt-2">
                    Comienza registrando tu primer cliente
                </p>
                <a href="{{ route('clientes.create') }}" 
                   class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg hover:shadow-md">
                    <i class="fas fa-plus mr-2"></i> Crear primer cliente
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Productos Populares -->
<section class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white">
                Productos/Servicios Destacados
            </h2>
            <a href="{{ route('productos.create') }}" 
               class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-200 flex items-center hover:shadow-md">
                <i class="fas fa-plus mr-2"></i> Nuevo Producto
            </a>
        </div>

        @if(isset($productos_populares) && $productos_populares->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($productos_populares as $producto)
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-900 dark:text-white">
                                {{ $producto->nombre ?? 'Producto' }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                {{ Str::limit($producto->descripcion ?? 'Sin descripción', 60) }}
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ ($producto->estado ?? false) ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                            {{ ($producto->estado ?? false) ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Precio</p>
                            <p class="font-bold text-gray-900 dark:text-white">
                                ${{ number_format($producto->precio ?? 0, 2) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Existencia</p>
                            <p class="font-bold text-gray-900 dark:text-white">
                                {{ $producto->existencia ?? 0 }} unidades
                            </p>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600 flex justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Descuento: {{ $producto->descuento ?? 0 }}%
                        </span>
                        <a href="{{ route('productos.edit', $producto->id) }}" 
                           class="text-purple-600 dark:text-purple-400 hover:underline text-sm flex items-center">
                            <i class="fas fa-edit mr-1"></i> Editar
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-tshirt text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">
                    No hay productos registrados aún
                </h3>
                <p class="text-gray-500 dark:text-gray-500 mt-2">
                    Comienza agregando productos o servicios
                </p>
                <a href="{{ route('productos.create') }}" 
                   class="mt-4 inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg hover:shadow-md">
                    <i class="fas fa-plus mr-2"></i> Crear primer producto
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Acciones rápidas -->
<section class="py-12 bg-white dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-10 text-gray-800 dark:text-white">
            Acciones Rápidas
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Acción 1 -->
            <a href="{{ route('clientes.create') }}" 
               class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-xl p-6 text-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                <div class="text-3xl mb-3">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Nuevo Cliente</h3>
                <p class="text-blue-100 text-sm">Agregar cliente al sistema</p>
            </a>
            
            <!-- Acción 2 -->
            <a href="{{ route('productos.create') }}" 
               class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-xl p-6 text-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                <div class="text-3xl mb-3">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Nuevo Producto</h3>
                <p class="text-purple-100 text-sm">Agregar producto/servicio</p>
            </a>
            
            <!-- Acción 3 -->
            <a href="{{ route('categorias.index') }}" 
               class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-xl p-6 text-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                <div class="text-3xl mb-3">
                    <i class="fas fa-tags"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Categorías</h3>
                <p class="text-green-100 text-sm">Gestionar categorías</p>
            </a>
            
            <!-- Acción 4 -->
            <a href="{{ route('mapa') }}" 
               class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl p-6 text-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                <div class="text-3xl mb-3">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Ubicación</h3>
                <p class="text-red-100 text-sm">Ver ubicación del negocio</p>
            </a>
        </div>
    </div>
</section>
@endauth

<!-- Llamada a la acción final -->
<section class="py-12 bg-gradient-to-r from-blue-500 to-purple-600 dark:from-gray-800 dark:to-gray-900 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-6">
            @auth
                ¿Necesitas ayuda?
            @else
                ¿Listo para optimizar tu tintorería?
            @endauth
        </h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            @auth
                Gestiona todos los aspectos de tu negocio desde una sola plataforma. 
                Simple, eficiente y profesional.
            @else
                Únete a nuestra plataforma y lleva tu tintorería al siguiente nivel. 
                Simple, eficiente y profesional.
            @endauth
        </p>
        <div class="flex flex-wrap justify-center gap-6">
            @auth
                <a href="{{ route('clientes.index') }}" 
                   class="bg-white text-blue-600 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-chart-line mr-3"></i> Ver Dashboard Completo
                </a>
                <a href="{{ route('mapa') }}" 
                   class="bg-transparent border-2 border-white hover:bg-white hover:text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:shadow-xl">
                    <i class="fas fa-map-marked-alt mr-3"></i> Ver Ubicación
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="bg-white text-blue-600 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fab fa-google mr-3"></i> Comenzar con Google
                </a>
                <a href="#features" 
                   class="bg-transparent border-2 border-white hover:bg-white hover:text-purple-600 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:shadow-xl">
                    <i class="fas fa-info-circle mr-3"></i> Ver Características
                </a>
            @endauth
        </div>
    </div>
</section>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
.animate-fade-in {
    animation: fadeIn 0.8s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hover-lift:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Smooth transitions */
* {
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
</style>
@endsection