<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - OneTapLaundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <i class="fas fa-tshirt text-2xl text-blue-600 mr-2"></i>
                        <span class="text-xl font-bold text-gray-800">OneTapLaundry</span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                    <div class="flex items-center space-x-3">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" 
                                 alt="Avatar" 
                                 class="w-8 h-8 rounded-full">
                        @else
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="text-gray-700">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                <i class="fas fa-sign-out-alt mr-2"></i>Salir
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-8 text-white mb-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">¡Hola, {{ Auth::user()->name }}! 👋</h1>
                    <p class="text-blue-100">Bienvenido al sistema de gestión de tintorerías</p>
                    <p class="text-sm mt-2 opacity-90">
                        <i class="fas fa-envelope mr-1"></i> {{ Auth::user()->email }}
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" 
                                 alt="Avatar" 
                                 class="w-16 h-16 rounded-full border-4 border-white/30">
                        @else
                            <div class="text-2xl">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">{{ $estadisticas['clientes_total'] }}</h3>
                        <p class="text-gray-600">Clientes</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-tshirt text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">{{ $estadisticas['productos_total'] }}</h3>
                        <p class="text-gray-600">Productos</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-clipboard-list text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">{{ $estadisticas['pedidos_total'] }}</h3>
                        <p class="text-gray-600">Pedidos</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-red-100 text-red-600 mr-4">
                        <i class="fas fa-user-cog text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">{{ $estadisticas['administradores_total'] }}</h3>
                        <p class="text-gray-600">Usuarios</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Acciones Rápidas</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('clientes.create') }}" 
                   class="p-4 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition flex items-center">
                    <div class="p-2 bg-blue-100 text-blue-600 rounded-lg mr-3">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h3 class="font-medium">Nuevo Cliente</h3>
                        <p class="text-sm text-gray-600">Agregar cliente</p>
                    </div>
                </a>
                
                <a href="{{ route('productos.create') }}" 
                   class="p-4 border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition flex items-center">
                    <div class="p-2 bg-purple-100 text-purple-600 rounded-lg mr-3">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div>
                        <h3 class="font-medium">Nuevo Producto</h3>
                        <p class="text-sm text-gray-600">Agregar producto</p>
                    </div>
                </a>
                
                <a href="{{ route('perfil') }}" 
                   class="p-4 border border-gray-200 rounded-lg hover:bg-green-50 hover:border-green-300 transition flex items-center">
                    <div class="p-2 bg-green-100 text-green-600 rounded-lg mr-3">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <div>
                        <h3 class="font-medium">Mi Perfil</h3>
                        <p class="text-sm text-gray-600">Ver perfil</p>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $modules = [
                    ['route' => 'clientes.index', 'icon' => 'users', 'color' => 'blue', 'title' => 'Clientes', 'desc' => 'Gestionar clientes'],
                    ['route' => 'productos.index', 'icon' => 'tshirt', 'color' => 'purple', 'title' => 'Productos', 'desc' => 'Gestionar productos'],
                    ['route' => 'administradores.index', 'icon' => 'user-cog', 'color' => 'green', 'title' => 'Usuarios', 'desc' => 'Gestionar usuarios'],
                    ['route' => 'categorias.index', 'icon' => 'tags', 'color' => 'red', 'title' => 'Categorías', 'desc' => 'Gestionar categorías'],
                    ['route' => 'tipo-prendas.index', 'icon' => 'shirt', 'color' => 'yellow', 'title' => 'Prendas', 'desc' => 'Tipos de prenda'],
                    ['route' => 'tipo-servicios.index', 'icon' => 'concierge-bell', 'color' => 'indigo', 'title' => 'Servicios', 'desc' => 'Tipos de servicio'],
                    ['route' => 'colores.index', 'icon' => 'palette', 'color' => 'pink', 'title' => 'Colores', 'desc' => 'Gestionar colores'],
                    ['route' => 'configuracion', 'icon' => 'cog', 'color' => 'gray', 'title' => 'Configuración', 'desc' => 'Ajustes del sistema'],
                ];
            @endphp
            
            @foreach($modules as $module)
                <a href="{{ route($module['route']) }}" 
                   class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow border border-transparent hover:border-{{ $module['color'] }}-300">
                    <div class="flex items-center mb-4">
                        <div class="p-3 rounded-lg bg-{{ $module['color'] }}-100 text-{{ $module['color'] }}-600 mr-4">
                            <i class="fas fa-{{ $module['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">{{ $module['title'] }}</h3>
                            <p class="text-sm text-gray-600">{{ $module['desc'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-{{ $module['color'] }}-600 font-medium">
                            Acceder <i class="fas fa-arrow-right ml-1"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="container mx-auto px-4 py-6">
            <div class="text-center text-gray-600">
                <p>© {{ date('Y') }} OneTapLaundry. Sistema de gestión para tintorerías.</p>
                <p class="text-sm mt-2">Autenticado con Google • Usuario: {{ Auth::user()->email }}</p>
            </div>
        </div>
    </footer>
</body>
</html>