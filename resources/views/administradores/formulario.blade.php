@extends('layouts.app')

@section('titulo', 'Nuevo Administrador')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-purple-50 to-pink-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-10 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                    </svg>
                    Registro de Administrador
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-400 dark:to-pink-400 mb-2">
                    Nuevo Administrador
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Registra un nuevo miembro del equipo administrativo
                </p>
            </div>
            <a href="{{ route('administradores.index') }}" 
               class="mt-6 md:mt-0 inline-flex items-center px-6 py-3 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl shadow-lg text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver al listado
            </a>
        </div>

        <!-- Formulario -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden transition-all duration-500 hover:shadow-3xl">
            <div class="p-8 md:p-10">
                
                @if($errors->any())
                    <div class="mb-8 bg-gradient-to-r from-red-50 to-red-100 dark:from-red-900/30 dark:to-red-800/30 border-l-8 border-red-500 rounded-2xl p-6 animate-pulse">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-bold text-red-800 dark:text-red-200 mb-2">¡Por favor corrige los siguientes errores!</h3>
                                <ul class="list-disc list-inside space-y-1 text-sm text-red-700 dark:text-red-300">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- IMPORTANTE: enctype="multipart/form-data" -->
                <form action="{{ route('administradores.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div class="grid lg:grid-cols-3 gap-8">
                        <!-- Columna Izquierda: Datos personales y cuenta -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Card Información Personal -->
                            <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800">
                                <h3 class="text-xl font-bold text-purple-800 dark:text-purple-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    Información Personal
                                </h3>
                                
                                <div class="grid md:grid-cols-2 gap-6">
                                    <!-- Nombres -->
                                    <div>
                                        <label for="nombres" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Nombres <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-purple-500 group-focus-within:text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                                </svg>
                                            </div>
                                            <input type="text" 
                                                   id="nombres" 
                                                   name="nombres" 
                                                   value="{{ old('nombres') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="Ej: Juan Carlos">
                                        </div>
                                    </div>

                                    <!-- Apellidos -->
                                    <div>
                                        <label for="apellidos" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Apellidos <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-purple-500 group-focus-within:text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                                </svg>
                                            </div>
                                            <input type="text" 
                                                   id="apellidos" 
                                                   name="apellidos" 
                                                   value="{{ old('apellidos') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="Ej: Pérez García">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Credenciales -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800">
                                <h3 class="text-xl font-bold text-blue-800 dark:text-blue-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Credenciales de Acceso
                                </h3>
                                
                                <div class="grid md:grid-cols-2 gap-6">
                                    <!-- Correo -->
                                    <div>
                                        <label for="correo" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Correo Electrónico <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                                </svg>
                                            </div>
                                            <input type="email" 
                                                   id="correo" 
                                                   name="correo" 
                                                   value="{{ old('correo') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="admin@tintoreria.com">
                                        </div>
                                    </div>

                                    <!-- Usuario -->
                                    <div>
                                        <label for="usuario" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Nombre de Usuario <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                                </svg>
                                            </div>
                                            <input type="text" 
                                                   id="usuario" 
                                                   name="usuario" 
                                                   value="{{ old('usuario') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="usuario123">
                                        </div>
                                    </div>

                                    <!-- Contraseña -->
                                    <div>
                                        <label for="contraseña" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Contraseña <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <input type="password" 
                                                   id="contraseña" 
                                                   name="contraseña" 
                                                   required
                                                   minlength="8"
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="•••••••• (mínimo 8 caracteres)">
                                        </div>
                                    </div>

                                    <!-- Confirmar Contraseña -->
                                    <div>
                                        <label for="confirmar_contraseña" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Confirmar Contraseña <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <input type="password" 
                                                   id="confirmar_contraseña" 
                                                   name="confirmar_contraseña" 
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="••••••••">
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                    <span class="font-semibold">Requisitos:</span> Mínimo 8 caracteres, incluir letras y números
                                </p>
                            </div>

                            <!-- Card Rol y Estado -->
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-green-200 dark:border-green-800">
                                <h3 class="text-xl font-bold text-green-800 dark:text-green-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356.257l-1.68 3.683a.732.732 0 00.002.634l1.941 4.253a1.114 1.114 0 001.016.628h6.23a1.114 1.114 0 001.016-.628l1.94-4.253a.732.732 0 00.003-.634l-1.68-3.683a1 1 0 01.356-.257l2.538-1.131a1 1 0 000-1.84l-7-3zM8.5 7.5a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"/>
                                    </svg>
                                    Rol y Estado
                                </h3>
                                
                                <div class="grid md:grid-cols-2 gap-6">
                                    <!-- Rol - SELECT DINÁMICO -->
                                    <div>
                                        <label for="rol" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Rol <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-green-500 group-focus-within:text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356.257l-1.68 3.683a.732.732 0 00.002.634l1.941 4.253a1.114 1.114 0 001.016.628h6.23a1.114 1.114 0 001.016-.628l1.94-4.253a.732.732 0 00.003-.634l-1.68-3.683a1 1 0 01.356-.257l2.538-1.131a1 1 0 000-1.84l-7-3z"/>
                                                </svg>
                                            </div>
                                            <select id="rol" 
                                                    name="rol"
                                                    required
                                                    class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all group-hover:border-green-300">
                                                <option value="" disabled {{ old('rol') ? '' : 'selected' }}>Selecciona un rol</option>
                                                <option value="Admin Principal" {{ old('rol') == 'Admin Principal' ? 'selected' : '' }}>👑 Admin Principal</option>
                                                <option value="Administrador" {{ old('rol') == 'Administrador' ? 'selected' : '' }}>🛡️ Administrador</option>
                                                <option value="Moderador" {{ old('rol') == 'Moderador' ? 'selected' : '' }}>🔰 Moderador</option>
                                                <option value="Soporte Técnico" {{ old('rol') == 'Soporte Técnico' ? 'selected' : '' }}>🛠️ Soporte Técnico</option>
                                                <option value="Ventas" {{ old('rol') == 'Ventas' ? 'selected' : '' }}>💰 Ventas</option>
                                                <option value="Logística" {{ old('rol') == 'Logística' ? 'selected' : '' }}>📦 Logística</option>
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Estado -->
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Estado <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="flex items-center space-x-6 h-full pt-2">
                                            <label class="flex items-center p-3 bg-white dark:bg-gray-700 rounded-xl border-2 border-green-200 dark:border-green-800 hover:border-green-500 transition-all cursor-pointer">
                                                <input type="radio" 
                                                       name="estado" 
                                                       value="1" 
                                                       {{ old('estado', '1') == '1' ? 'checked' : '' }}
                                                       required
                                                       class="h-5 w-5 text-green-600 focus:ring-green-500 border-gray-300 dark:border-gray-600">
                                                <span class="ml-2 text-gray-700 dark:text-gray-300 font-medium">
                                                    <span class="block">Activo</span>
                                                </span>
                                            </label>
                                            <label class="flex items-center p-3 bg-white dark:bg-gray-700 rounded-xl border-2 border-red-200 dark:border-red-800 hover:border-red-500 transition-all cursor-pointer">
                                                <input type="radio" 
                                                       name="estado" 
                                                       value="0"
                                                       {{ old('estado') == '0' ? 'checked' : '' }}
                                                       required
                                                       class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300 dark:border-gray-600">
                                                <span class="ml-2 text-gray-700 dark:text-gray-300 font-medium">
                                                    <span class="block">Inactivo</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Foto del Administrador - REQUIRED -->
                        <div class="lg:col-span-1">
                            <div class="bg-gradient-to-br from-pink-50 to-rose-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-pink-200 dark:border-pink-800 sticky top-24">
                                <h3 class="text-xl font-bold text-pink-800 dark:text-pink-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                    Foto del Administrador
                                </h3>
                                
                                <div class="space-y-6">
                                    <!-- Preview de imagen -->
                                    <div class="flex justify-center">
                                        <div id="imagePreview" class="relative w-48 h-48 rounded-2xl border-4 border-dashed border-pink-300 dark:border-pink-700 bg-gray-50 dark:bg-gray-600 flex items-center justify-center overflow-hidden transition-all duration-300 hover:border-pink-500">
                                            <img id="previewImg" src="#" alt="Vista previa" class="hidden w-full h-full object-cover">
                                            <div id="previewPlaceholder" class="text-center p-4">
                                                <svg class="mx-auto h-16 w-16 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                                    Vista previa de la foto
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Input de imagen - REQUIRED -->
                                    <div>
                                        <label for="imagen" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Seleccionar Foto <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <input type="file" 
                                                   id="imagen" 
                                                   name="imagen" 
                                                   accept="image/jpeg,image/png,image/jpg"
                                                   required
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                                   onchange="previewImage(this)">
                                            <div class="w-full px-4 py-3 bg-pink-50 dark:bg-pink-900/30 border-2 border-pink-300 dark:border-pink-700 rounded-xl text-pink-700 dark:text-pink-300 font-medium flex items-center justify-center group-hover:bg-pink-100 dark:group-hover:bg-pink-900/50 transition-all">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                </svg>
                                                Subir foto
                                            </div>
                                        </div>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            Formatos: JPG, PNG (Máximo 2MB)
                                        </p>
                                    </div>

                                    <!-- Nota informativa -->
                                    <div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-xl border border-blue-200 dark:border-blue-800">
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                            <div>
                                                <p class="text-sm font-medium text-blue-800 dark:text-blue-300">
                                                    La foto es obligatoria
                                                </p>
                                                <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">
                                                    Se usará para identificar al administrador en el sistema
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex flex-col sm:flex-row justify-end gap-4 pt-8 border-t-2 border-gray-200 dark:border-gray-700">
                        <a href="{{ route('administradores.index') }}" 
                           class="px-8 py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg text-center">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Crear Administrador
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function previewImage(input) {
    const preview = document.getElementById('previewImg');
    const placeholder = document.getElementById('previewPlaceholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
}
</script>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
@endsection