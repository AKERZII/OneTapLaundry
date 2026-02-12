@extends('layouts.app')

@section('titulo', 'Detalles del Producto')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-green-50 to-emerald-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-8 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                    </svg>
                    Detalles del Producto
                </div>
                <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-2">
                    {{ $producto->nombre }}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Información completa del producto #{{ $producto->id }}
                </p>
            </div>
            <div class="mt-6 md:mt-0 flex space-x-3">
                <a href="{{ route('productos.edit', $producto->id) }}" 
                   class="inline-flex items-center px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Editar
                </a>
                <a href="{{ route('productos.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver
                </a>
            </div>
        </div>

        <!-- Contenido - SOLO VISUALIZACIÓN -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Columna Izquierda: Galería de imágenes -->
                    <div class="lg:col-span-1">
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                </svg>
                                Galería de Imágenes
                            </h3>
                            
                            <!-- Imagen principal grande -->
                            <div class="mb-4">
                                <div class="relative w-full h-64 rounded-xl border-4 border-green-500 dark:border-green-700 overflow-hidden shadow-xl">
                                    <img id="mainImage" 
                                         src="{{ $producto->imagen1_url }}" 
                                         alt="{{ $producto->nombre }}"
                                         class="w-full h-full object-cover">
                                </div>
                            </div>
                            
                            <!-- Miniaturas -->
                            <div class="grid grid-cols-3 gap-3">
                                <div class="relative h-20 rounded-lg border-2 border-green-300 dark:border-green-700 overflow-hidden cursor-pointer hover:border-green-600 transition-all transform hover:scale-105"
                                     onclick="document.getElementById('mainImage').src='{{ $producto->imagen1_url }}'">
                                    <img src="{{ $producto->imagen1_url }}" 
                                         alt="Imagen 1"
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="relative h-20 rounded-lg border-2 border-gray-300 dark:border-gray-700 overflow-hidden cursor-pointer hover:border-green-600 transition-all transform hover:scale-105"
                                     onclick="document.getElementById('mainImage').src='{{ $producto->imagen2_url }}'">
                                    <img src="{{ $producto->imagen2_url }}" 
                                         alt="Imagen 2"
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="relative h-20 rounded-lg border-2 border-gray-300 dark:border-gray-700 overflow-hidden cursor-pointer hover:border-green-600 transition-all transform hover:scale-105"
                                     onclick="document.getElementById('mainImage').src='{{ $producto->imagen3_url }}'">
                                    <img src="{{ $producto->imagen3_url }}" 
                                         alt="Imagen 3"
                                         class="w-full h-full object-cover">
                                </div>
                            </div>
                            
                            @if(!$producto->tiene_imagenes)
                                <div class="mt-4 text-center p-4 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl">
                                    <p class="text-sm text-yellow-700 dark:text-yellow-300">
                                        Este producto no tiene imágenes disponibles.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Columna Derecha: Información del producto -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Estado y categorías -->
                        <div class="flex flex-wrap gap-3 mb-4">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                {{ $producto->estado ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                <span class="w-2 h-2 rounded-full mr-2 {{ $producto->estado ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                {{ $producto->estado_texto }}
                            </span>
                            
                            <span class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full text-sm font-semibold">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                                </svg>
                                {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                            </span>
                            
                            <span class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 rounded-full text-sm font-semibold">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM6 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zM5 11a2 2 0 012-2h6a2 2 0 012 2v3a2 2 0 01-2 2H7a2 2 0 01-2-2v-3z"/>
                                </svg>
                                {{ $producto->tipoPrenda->nombre ?? 'Sin tipo' }}
                            </span>
                            
                            @if($producto->tipoServicio)
                                <span class="inline-flex items-center px-4 py-2 bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200 rounded-full text-sm font-semibold">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $producto->tipoServicio->nombre }}
                                </span>
                            @endif
                        </div>

                        <!-- Descripción -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-4a1 1 0 01-1-1v-4a1 1 0 00-1-1H8a1 1 0 00-1 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
                                </svg>
                                Descripción
                            </h3>
                            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">
                                {{ $producto->descripcion ?? 'Sin descripción' }}
                            </p>
                        </div>

                        <!-- Precios y stock -->
                        <div class="grid md:grid-cols-3 gap-6">
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-green-200 dark:border-green-800 text-center">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Precio</p>
                                <p class="text-3xl font-bold text-green-600 dark:text-green-400">
                                    {{ $producto->precio_formateado }}
                                </p>
                            </div>
                            
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800 text-center">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Stock Disponible</p>
                                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                                    {{ $producto->existencia }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">unidades</p>
                            </div>
                            
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800 text-center">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Descuento</p>
                                <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                                    {{ $producto->descuento_formateado }}
                                </p>
                                @if($producto->descuento > 0)
                                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">
                                        Precio final: ${{ number_format($producto->precio * (1 - $producto->descuento/100), 2) }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Información adicional -->
                        <div class="bg-gradient-to-br from-yellow-50 to-amber-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-yellow-200 dark:border-yellow-800">
                            <h3 class="text-lg font-bold text-yellow-800 dark:text-yellow-300 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 00-1 1v1.323l-3.954 1.582-1.599-.8a1 1 0 00-.894 1.79l1.233.616-1.738 5.42a1 1 0 00.285 1.05A3.989 3.989 0 005 15a3.989 3.989 0 002.667-1.019 1 1 0 00.285-1.05L6.237 7.582 9 6.477V16H7a1 1 0 100 2h6a1 1 0 100-2h-2V6.477l2.763 1.105-1.715 5.349a1 1 0 00.285 1.05A3.989 3.989 0 0015 15a3.989 3.989 0 002.667-1.019 1 1 0 00.285-1.05l-1.738-5.42 1.233-.616a1 1 0 00-.894-1.79l-1.599.8L11 4.323V3a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                Información del Producto
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">ID de Producto</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">#{{ $producto->id }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Categoría</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $producto->categoria->nombre ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Tipo de Prenda</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $producto->tipoPrenda->nombre ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Tipo de Servicio</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $producto->tipoServicio->nombre ?? 'N/A' }}</p>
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