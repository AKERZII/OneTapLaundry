@extends('layouts.app')

@section('titulo', 'Editar Producto')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-amber-50 to-orange-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-10 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                    </svg>
                    Editar Producto
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600 dark:from-amber-400 dark:to-orange-400 mb-2">
                    Editar Producto
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Actualiza la información del producto #{{ $producto->id }}
                </p>
            </div>
            <a href="{{ route('productos.index') }}" 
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
                <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid lg:grid-cols-3 gap-8">
                        <!-- Columna Izquierda: Información del producto -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Card Información Básica -->
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-green-200 dark:border-green-800">
                                <h3 class="text-xl font-bold text-green-800 dark:text-green-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-4a1 1 0 01-1-1v-4a1 1 0 00-1-1H8a1 1 0 00-1 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
                                    </svg>
                                    Información Básica
                                </h3>
                                
                                <!-- Nombre -->
                                <div class="mb-6">
                                    <label for="nombre" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                        Nombre del Producto <span class="text-red-500 text-lg">*</span>
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-green-500 group-focus-within:text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-4a1 1 0 01-1-1v-4a1 1 0 00-1-1H8a1 1 0 00-1 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <input type="text" 
                                               id="nombre" 
                                               name="nombre" 
                                               value="{{ old('nombre', $producto->nombre) }}"
                                               required
                                               class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all group-hover:border-green-300"
                                               placeholder="Ej: Lavado en seco premium">
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div>
                                    <label for="descripcion" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                        Descripción
                                    </label>
                                    <textarea id="descripcion" 
                                              name="descripcion" 
                                              rows="4"
                                              class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all resize-none"
                                              placeholder="Describe el producto o servicio...">{{ old('descripcion', $producto->descripcion) }}</textarea>
                                </div>
                            </div>

                            <!-- Card Categorías y Tipos (SELECTS DINÁMICOS) -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800">
                                <h3 class="text-xl font-bold text-blue-800 dark:text-blue-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                                    </svg>
                                    Clasificación
                                </h3>
                                
                                <div class="grid md:grid-cols-3 gap-6">
                                    <!-- Categoría - SELECT DINÁMICO -->
                                    <div>
                                        <label for="categoria_id" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Categoría <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                                                </svg>
                                            </div>
                                            <select id="categoria_id" 
                                                    name="categoria_id"
                                                    required
                                                    class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300">
                                                <option value="" disabled>Selecciona una categoría</option>
                                                @foreach($categorias as $categoria)
                                                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                                        {{ $categoria->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tipo de Prenda - SELECT DINÁMICO -->
                                    <div>
                                        <label for="tipo_prenda_id" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Tipo de Prenda <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M4 3a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM6 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zM5 11a2 2 0 012-2h6a2 2 0 012 2v3a2 2 0 01-2 2H7a2 2 0 01-2-2v-3z"/>
                                                </svg>
                                            </div>
                                            <select id="tipo_prenda_id" 
                                                    name="tipo_prenda_id"
                                                    required
                                                    class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300">
                                                <option value="" disabled>Selecciona un tipo</option>
                                                @foreach($tipoPrendas as $tipoPrenda)
                                                    <option value="{{ $tipoPrenda->id }}" {{ old('tipo_prenda_id', $producto->tipo_prenda_id) == $tipoPrenda->id ? 'selected' : '' }}>
                                                        {{ $tipoPrenda->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tipo de Servicio - SELECT DINÁMICO -->
                                    <div>
                                        <label for="tipo_servicio_id" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Tipo de Servicio
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <select id="tipo_servicio_id" 
                                                    name="tipo_servicio_id"
                                                    class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300">
                                                <option value="">Sin servicio específico</option>
                                                @foreach($tipoServicios as $tipoServicio)
                                                    <option value="{{ $tipoServicio->id }}" {{ old('tipo_servicio_id', $producto->tipo_servicio_id) == $tipoServicio->id ? 'selected' : '' }}>
                                                        {{ $tipoServicio->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Precios y Stock -->
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800">
                                <h3 class="text-xl font-bold text-purple-800 dark:text-purple-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.51-1.31c-.562-.649-1.413-1.076-2.353-1.253V5z" clip-rule="evenodd"/>
                                    </svg>
                                    Precio y Stock
                                </h3>
                                
                                <div class="grid md:grid-cols-3 gap-6">
                                    <!-- Precio -->
                                    <div>
                                        <label for="precio" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Precio <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-purple-500 font-bold">$</span>
                                            </div>
                                            <input type="number" 
                                                   id="precio" 
                                                   name="precio" 
                                                   value="{{ old('precio', $producto->precio) }}"
                                                   required
                                                   step="0.01"
                                                   min="0"
                                                   class="w-full pl-8 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="0.00">
                                        </div>
                                    </div>

                                    <!-- Existencia -->
                                    <div>
                                        <label for="existencia" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Stock <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                                    <path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <input type="number" 
                                                   id="existencia" 
                                                   name="existencia" 
                                                   value="{{ old('existencia', $producto->existencia) }}"
                                                   required
                                                   min="0"
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="0">
                                        </div>
                                    </div>

                                    <!-- Descuento -->
                                    <div>
                                        <label for="descuento" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Descuento (%)
                                        </label>
                                        <div class="relative group">
                                            <input type="number" 
                                                   id="descuento" 
                                                   name="descuento" 
                                                   value="{{ old('descuento', $producto->descuento) }}"
                                                   step="0.01"
                                                   min="0"
                                                   max="100"
                                                   class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="0">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="bg-gradient-to-br from-yellow-50 to-amber-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-yellow-200 dark:border-yellow-800">
                                <h3 class="text-xl font-bold text-yellow-800 dark:text-yellow-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.616a1 1 0 01.894-1.79l1.599.8L9 4.323V3a1 1 0 011-1zm-5 8.274l-.818 2.552c.313.11.65.174 1 .174.35 0 .687-.064 1-.174L5 10.274zm10 0l-.818 2.552c.313.11.65.174 1 .174.35 0 .687-.064 1-.174L15 10.274z" clip-rule="evenodd"/>
                                    </svg>
                                    Estado del Producto
                                </h3>
                                
                                <div class="flex items-center space-x-8">
                                    <label class="flex items-center p-4 bg-white dark:bg-gray-700 rounded-xl border-2 border-green-200 dark:border-green-800 hover:border-green-500 transition-all cursor-pointer">
                                        <input type="radio" 
                                               name="estado" 
                                               value="1" 
                                               {{ old('estado', $producto->estado) == 1 ? 'checked' : '' }}
                                               required
                                               class="h-5 w-5 text-green-600 focus:ring-green-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-3 text-gray-700 dark:text-gray-300 font-medium">
                                            <span class="block text-lg">Activo</span>
                                            <span class="text-xs text-gray-500">Producto disponible para la venta</span>
                                        </span>
                                    </label>
                                    <label class="flex items-center p-4 bg-white dark:bg-gray-700 rounded-xl border-2 border-red-200 dark:border-red-800 hover:border-red-500 transition-all cursor-pointer">
                                        <input type="radio" 
                                               name="estado" 
                                               value="0"
                                               {{ old('estado', $producto->estado) == 0 ? 'checked' : '' }}
                                               required
                                               class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-3 text-gray-700 dark:text-gray-300 font-medium">
                                            <span class="block text-lg">Inactivo</span>
                                            <span class="text-xs text-gray-500">Producto no disponible</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: 3 Imágenes OPCIONALES con preview de imágenes actuales -->
                        <div class="lg:col-span-1 space-y-6">
                            <!-- Imagen 1 - Principal -->
                            <div class="bg-gradient-to-br from-amber-50 to-yellow-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-amber-200 dark:border-amber-800">
                                <h3 class="text-lg font-bold text-amber-800 dark:text-amber-300 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                    Imagen Principal
                                </h3>
                                
                                <div class="space-y-4">
                                    <!-- Imagen actual -->
                                    <div class="text-center">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Imagen actual:
                                        </p>
                                        <div class="relative w-full h-40 rounded-xl border-4 border-amber-300 dark:border-amber-700 overflow-hidden">
                                            <img src="{{ $producto->imagen1_url }}" 
                                                 alt="Imagen principal"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <!-- Input file - OPCIONAL -->
                                    <div>
                                        <label for="imagen1" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Cambiar imagen (opcional)
                                        </label>
                                        <div class="relative group">
                                            <input type="file" 
                                                   id="imagen1" 
                                                   name="imagen1" 
                                                   accept="image/jpeg,image/png,image/jpg"
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                                   onchange="previewImage(this, 'imgPreview1', 'placeholder1')">
                                            <div class="w-full px-4 py-3 bg-amber-50 dark:bg-amber-900/30 border-2 border-amber-300 dark:border-amber-700 rounded-xl text-amber-700 dark:text-amber-300 font-medium flex items-center justify-center group-hover:bg-amber-100 dark:group-hover:bg-amber-900/50 transition-all">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                </svg>
                                                Seleccionar nueva imagen
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Preview de nueva imagen -->
                                    <div id="newImagePreview1" class="hidden">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Nueva imagen:
                                        </p>
                                        <div class="relative w-full h-32 rounded-xl border-2 border-green-500 overflow-hidden">
                                            <img id="imgPreview1" src="#" alt="Vista previa" class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Imagen 2 -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800">
                                <h3 class="text-lg font-bold text-blue-800 dark:text-blue-300 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                                    </svg>
                                    Imagen 2
                                </h3>
                                
                                <div class="space-y-4">
                                    <!-- Imagen actual -->
                                    <div class="text-center">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Imagen actual:
                                        </p>
                                        <div class="relative w-full h-32 rounded-xl border-4 border-blue-300 dark:border-blue-700 overflow-hidden">
                                            <img src="{{ $producto->imagen2_url }}" 
                                                 alt="Imagen 2"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="imagen2" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Cambiar imagen (opcional)
                                        </label>
                                        <div class="relative group">
                                            <input type="file" 
                                                   id="imagen2" 
                                                   name="imagen2" 
                                                   accept="image/jpeg,image/png,image/jpg"
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                                   onchange="previewImage(this, 'imgPreview2', 'placeholder2')">
                                            <div class="w-full px-4 py-3 bg-blue-50 dark:bg-blue-900/30 border-2 border-blue-300 dark:border-blue-700 rounded-xl text-blue-700 dark:text-blue-300 font-medium flex items-center justify-center group-hover:bg-blue-100 dark:group-hover:bg-blue-900/50 transition-all">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                </svg>
                                                Seleccionar nueva imagen
                                            </div>
                                        </div>
                                    </div>

                                    <div id="newImagePreview2" class="hidden">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Nueva imagen:
                                        </p>
                                        <div class="relative w-full h-32 rounded-xl border-2 border-green-500 overflow-hidden">
                                            <img id="imgPreview2" src="#" alt="Vista previa" class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Imagen 3 -->
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800">
                                <h3 class="text-lg font-bold text-purple-800 dark:text-purple-300 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                        <path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    Imagen 3
                                </h3>
                                
                                <div class="space-y-4">
                                    <!-- Imagen actual -->
                                    <div class="text-center">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Imagen actual:
                                        </p>
                                        <div class="relative w-full h-32 rounded-xl border-4 border-purple-300 dark:border-purple-700 overflow-hidden">
                                            <img src="{{ $producto->imagen3_url }}" 
                                                 alt="Imagen 3"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="imagen3" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Cambiar imagen (opcional)
                                        </label>
                                        <div class="relative group">
                                            <input type="file" 
                                                   id="imagen3" 
                                                   name="imagen3" 
                                                   accept="image/jpeg,image/png,image/jpg"
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                                   onchange="previewImage(this, 'imgPreview3', 'placeholder3')">
                                            <div class="w-full px-4 py-3 bg-purple-50 dark:bg-purple-900/30 border-2 border-purple-300 dark:border-purple-700 rounded-xl text-purple-700 dark:text-purple-300 font-medium flex items-center justify-center group-hover:bg-purple-100 dark:group-hover:bg-purple-900/50 transition-all">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                </svg>
                                                Seleccionar nueva imagen
                                            </div>
                                        </div>
                                    </div>

                                    <div id="newImagePreview3" class="hidden">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Nueva imagen:
                                        </p>
                                        <div class="relative w-full h-32 rounded-xl border-2 border-green-500 overflow-hidden">
                                            <img id="imgPreview3" src="#" alt="Vista previa" class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Nota informativa -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-4 rounded-xl border-2 border-blue-300 dark:border-blue-700">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-bold text-blue-800 dark:text-blue-300">
                                            Las imágenes son opcionales al editar
                                        </p>
                                        <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">
                                            Si no seleccionas una nueva imagen, se mantendrá la imagen actual.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex flex-col sm:flex-row justify-end gap-4 pt-8 border-t-2 border-gray-200 dark:border-gray-700">
                        <a href="{{ route('productos.index') }}" 
                           class="px-8 py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg text-center">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-8 py-4 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function previewImage(input, imgId, previewContainerId) {
    const preview = document.getElementById(imgId);
    const previewContainer = document.getElementById('newImage' + previewContainerId.charAt(0).toUpperCase() + previewContainerId.slice(1));
    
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