@extends('layouts.app')

@section('titulo', 'Editar Administrador')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-amber-50 to-orange-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-10 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                    </svg>
                    Editar Administrador
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600 dark:from-amber-400 dark:to-orange-400 mb-2">
                    Editar Administrador
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Actualiza la información del administrador #{{ $administrador->id }}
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
                    <div class="mb-8 bg-gradient-to-r from-red-50 to-red-100 dark:from-red-900/30 dark:to-red-800/30 border-l-8 border-red-500 rounded-2xl p-6">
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
                <form action="{{ route('administradores.update', $administrador->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')
                    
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
                                                   value="{{ old('nombres', $administrador->nombres) }}"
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
                                                   value="{{ old('apellidos', $administrador->apellidos) }}"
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
                                                   value="{{ old('correo', $administrador->correo) }}"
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
                                                   value="{{ old('usuario', $administrador->usuario) }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="usuario123">
                                        </div>
                                    </div>

                                    <!-- Nueva Contraseña (opcional) -->
                                    <div>
                                        <label for="contraseña" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Nueva Contraseña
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
                                                   minlength="8"
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="Dejar vacío para mantener actual">
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">Mínimo 8 caracteres</p>
                                    </div>

                                    <!-- Confirmar Nueva Contraseña -->
                                    <div>
                                        <label for="confirmar_contraseña" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Confirmar Nueva Contraseña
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
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="Confirmar nueva contraseña">
                                        </div>
                                    </div>
                                </div>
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
                                                <option value="" disabled>Selecciona un rol</option>
                                                <option value="Admin Principal" {{ old('rol', $administrador->rol) == 'Admin Principal' ? 'selected' : '' }}>👑 Admin Principal</option>
                                                <option value="Administrador" {{ old('rol', $administrador->rol) == 'Administrador' ? 'selected' : '' }}>🛡️ Administrador</option>
                                                <option value="Moderador" {{ old('rol', $administrador->rol) == 'Moderador' ? 'selected' : '' }}>🔰 Moderador</option>
                                                <option value="Soporte Técnico" {{ old('rol', $administrador->rol) == 'Soporte Técnico' ? 'selected' : '' }}>🛠️ Soporte Técnico</option>
                                                <option value="Ventas" {{ old('rol', $administrador->rol) == 'Ventas' ? 'selected' : '' }}>💰 Ventas</option>
                                                <option value="Logística" {{ old('rol', $administrador->rol) == 'Logística' ? 'selected' : '' }}>📦 Logística</option>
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
                                                       {{ old('estado', $administrador->estado) == 1 ? 'checked' : '' }}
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
                                                       {{ old('estado', $administrador->estado) == 0 ? 'checked' : '' }}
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

                        <!-- Columna Derecha: Foto del Administrador -->
                        <div class="lg:col-span-1">
                            <div class="bg-gradient-to-br from-amber-50 to-orange-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-amber-200 dark:border-amber-800 sticky top-24">
                                <h3 class="text-xl font-bold text-amber-800 dark:text-amber-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                    Foto del Administrador
                                </h3>
                                
                                <div class="space-y-6">
                                    <!-- Imagen actual -->
                                    <div class="text-center">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                            Foto actual:
                                        </p>
                                        <div class="relative w-40 h-40 mx-auto rounded-2xl border-4 border-amber-300 dark:border-amber-700 overflow-hidden shadow-lg">
                                            <img src="{{ $administrador->imagen_url }}" 
                                                 alt="Foto de {{ $administrador->nombre_completo }}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $administrador->nombre_completo }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $administrador->rol }}
                                        </p>
                                    </div>

                                    <!-- Input de imagen - OPCIONAL -->
                                    <div>
                                        <label for="imagen" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Cambiar foto (opcional)
                                        </label>
                                        <div class="relative group">
                                            <input type="file" 
                                                   id="imagen" 
                                                   name="imagen" 
                                                   accept="image/jpeg,image/png,image/jpg"
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                                   onchange="previewImage(this)">
                                            <div class="w-full px-4 py-3 bg-amber-50 dark:bg-amber-900/30 border-2 border-amber-300 dark:border-amber-700 rounded-xl text-amber-700 dark:text-amber-300 font-medium flex items-center justify-center group-hover:bg-amber-100 dark:group-hover:bg-amber-900/50 transition-all">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                </svg>
                                                Seleccionar nueva foto
                                            </div>
                                        </div>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            Formatos: JPG, PNG (Max. 2MB). Dejar vacío para mantener la foto actual.
                                        </p>
                                    </div>

                                    <!-- Preview de nueva imagen -->
                                    <div id="newImagePreview" class="hidden">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Nueva foto:
                                        </p>
                                        <div class="relative w-32 h-32 mx-auto rounded-xl border-2 border-green-500 overflow-hidden">
                                            <img id="previewImg" src="#" alt="Vista previa" class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-xl border border-blue-200 dark:border-blue-800">
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                            <div>
                                                <p class="text-sm font-medium text-blue-800 dark:text-blue-300">
                                                    La foto es opcional al editar
                                                </p>
                                                <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">
                                                    Si no seleccionas una nueva foto, se mantendrá la actual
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
                                class="px-8 py-4 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Actualizar Administrador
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
    const previewContainer = document.getElementById('newImagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.classList.add('hidden');
    }
}
</script>
@endsection