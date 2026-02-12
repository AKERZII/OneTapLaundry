@extends('layouts.app')

@section('titulo', 'Detalles del Administrador')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-purple-50 to-pink-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-8 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                    </svg>
                    Perfil de Administrador
                </div>
                <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-2">
                    {{ $administrador->nombre_completo }}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Información completa del administrador #{{ $administrador->id }}
                </p>
            </div>
            <div class="mt-6 md:mt-0 flex space-x-3">
                <a href="{{ route('administradores.edit', $administrador->id) }}" 
                   class="inline-flex items-center px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Editar
                </a>
                <a href="{{ route('administradores.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver
                </a>
            </div>
        </div>

        <!-- Contenido - SOLO VISUALIZACIÓN, SIN INPUTS -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Columna Izquierda: Foto y rol -->
                    <div class="md:col-span-1">
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800 text-center">
                            <!-- Foto del administrador -->
                            <div class="relative w-48 h-48 mx-auto rounded-2xl border-4 border-purple-300 dark:border-purple-700 overflow-hidden shadow-xl mb-4">
                                <img src="{{ $administrador->imagen_url }}" 
                                     alt="{{ $administrador->nombre_completo }}"
                                     class="w-full h-full object-cover">
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">
                                {{ $administrador->nombre_completo }}
                            </h3>
                            <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 mb-2">
                                @ {{ $administrador->usuario }}
                            </p>
                            
                            <!-- Badge de estado -->
                            <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                {{ $administrador->estado ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                <span class="w-2 h-2 rounded-full mr-2 {{ $administrador->estado ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                {{ $administrador->estado_texto }}
                            </div>
                            
                            <!-- ID -->
                            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">ID de Administrador</p>
                                <p class="text-lg font-mono font-bold text-gray-900 dark:text-white">#{{ $administrador->id }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Información detallada -->
                    <div class="md:col-span-2 space-y-6">
                        <!-- Información Personal -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                </svg>
                                Información Personal
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nombres</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $administrador->nombres }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Apellidos</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $administrador->apellidos }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Contacto -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800">
                            <h3 class="text-lg font-bold text-blue-800 dark:text-blue-300 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                Contacto y Acceso
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Correo Electrónico</p>
                                    <p class="text-lg text-gray-900 dark:text-white">{{ $administrador->correo }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Usuario</p>
                                    <p class="text-lg font-mono text-gray-900 dark:text-white">{{ $administrador->usuario }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Rol y Permisos -->
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-green-200 dark:border-green-800">
                            <h3 class="text-lg font-bold text-green-800 dark:text-green-300 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356.257l-1.68 3.683a.732.732 0 00.002.634l1.941 4.253a1.114 1.114 0 001.016.628h6.23a1.114 1.114 0 001.016-.628l1.94-4.253a.732.732 0 00.003-.634l-1.68-3.683a1 1 0 01.356-.257l2.538-1.131a1 1 0 000-1.84l-7-3z"/>
                                </svg>
                                Rol y Permisos
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Rol</p>
                                    <div class="mt-2">
                                        @switch($administrador->rol)
                                            @case('Admin Principal')
                                                <span class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 rounded-full text-sm font-semibold">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                                                    </svg>
                                                    👑 {{ $administrador->rol }}
                                                </span>
                                                @break
                                            @case('Administrador')
                                                <span class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full text-sm font-semibold">
                                                    🛡️ {{ $administrador->rol }}
                                                </span>
                                                @break
                                            @case('Moderador')
                                                <span class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded-full text-sm font-semibold">
                                                    🔰 {{ $administrador->rol }}
                                                </span>
                                                @break
                                            @case('Soporte Técnico')
                                                <span class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 rounded-full text-sm font-semibold">
                                                    🛠️ {{ $administrador->rol }}
                                                </span>
                                                @break
                                            @default
                                                <span class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 rounded-full text-sm font-semibold">
                                                    {{ $administrador->rol }}
                                                </span>
                                        @endswitch
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nivel de Acceso</p>
                                    @switch($administrador->rol)
                                        @case('Admin Principal')
                                            <p class="text-lg font-semibold text-purple-600 dark:text-purple-400">Total</p>
                                            @break
                                        @case('Administrador')
                                            <p class="text-lg font-semibold text-blue-600 dark:text-blue-400">Alto</p>
                                            @break
                                        @case('Moderador')
                                            <p class="text-lg font-semibold text-yellow-600 dark:text-yellow-400">Medio</p>
                                            @break
                                        @default
                                            <p class="text-lg font-semibold text-gray-600 dark:text-gray-400">Básico</p>
                                    @endswitch
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection