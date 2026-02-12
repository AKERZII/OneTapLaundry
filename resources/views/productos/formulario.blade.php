@extends('layouts.app')

@section('titulo', 'Nuevo Producto')

@section('contenido')
<section class="py-12 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                        Nuevo Producto
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Agrega un nuevo producto o servicio al catálogo
                    </p>
                </div>
                <a href="{{ route('productos.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Volver
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('productos.store') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nombre del Producto *
                            </label>
                            <input type="text" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="{{ old('nombre') }}"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Ej: Lavado en seco premium">
                        </div>

                        <div>
                            <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Descripción
                            </label>
                            <textarea id="descripcion" 
                                      name="descripcion" 
                                      rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                      placeholder="Describe el producto o servicio...">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="grid md:grid-cols-3 gap-6">
                            <div>
                                <label for="precio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Precio *
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">$</span>
                                    </div>
                                    <input type="number" 
                                           id="precio" 
                                           name="precio" 
                                           value="{{ old('precio') }}"
                                           required
                                           step="0.01"
                                           min="0"
                                           class="w-full pl-8 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           placeholder="0.00">
                                </div>
                            </div>

                            <div>
                                <label for="existencia" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Existencia *
                                </label>
                                <input type="number" 
                                       id="existencia" 
                                       name="existencia" 
                                       value="{{ old('existencia') }}"
                                       required
                                       min="0"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="Cantidad disponible">
                            </div>

                            <div>
                                <label for="descuento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Descuento (%)
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                           id="descuento" 
                                           name="descuento" 
                                           value="{{ old('descuento', 0) }}"
                                           step="0.01"
                                           min="0"
                                           max="100"
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           placeholder="0">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-3 gap-6">
                            <div>
                                <label for="categoria_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Categoría *
                                </label>
                                <select id="categoria_id" 
                                        name="categoria_id"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="">Selecciona una categoría</option>
                                    <option value="1" {{ old('categoria_id') == 1 ? 'selected' : '' }}>1 - Ropa casual</option>
                                    <option value="2" {{ old('categoria_id') == 2 ? 'selected' : '' }}>2 - Ropa formal</option>
                                    <option value="3" {{ old('categoria_id') == 3 ? 'selected' : '' }}>3 - Uniformes</option>
                                    <option value="4" {{ old('categoria_id') == 4 ? 'selected' : '' }}>4 - Accesorios</option>
                                </select>
                            </div>

                            <div>
                                <label for="tipo_prenda_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Tipo de Prenda *
                                </label>
                                <select id="tipo_prenda_id" 
                                        name="tipo_prenda_id"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="">Selecciona un tipo</option>
                                    <option value="1" {{ old('tipo_prenda_id') == 1 ? 'selected' : '' }}>1 - Camisa</option>
                                    <option value="2" {{ old('tipo_prenda_id') == 2 ? 'selected' : '' }}>2 - Pantalón</option>
                                    <option value="3" {{ old('tipo_prenda_id') == 3 ? 'selected' : '' }}>3 - Vestido</option>
                                    <option value="4" {{ old('tipo_prenda_id') == 4 ? 'selected' : '' }}>4 - Chaqueta</option>
                                </select>
                            </div>

                            <div>
                                <label for="tipo_servicio_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Tipo de Servicio
                                </label>
                                <select id="tipo_servicio_id" 
                                        name="tipo_servicio_id"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="">Selecciona un servicio</option>
                                    <option value="1" {{ old('tipo_servicio_id') == 1 ? 'selected' : '' }}>1 - Venta</option>
                                    <option value="2" {{ old('tipo_servicio_id') == 2 ? 'selected' : '' }}>2 - Renta</option>
                                    <option value="3" {{ old('tipo_servicio_id') == 3 ? 'selected' : '' }}>3 - Confección</option>
                                    <option value="4" {{ old('tipo_servicio_id') == 4 ? 'selected' : '' }}>4 - Ajuste</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Estado del Producto *
                            </label>
                            <div class="flex items-center space-x-6">
                                <label class="flex items-center">
                                    <input type="radio" 
                                           name="estado" 
                                           value="1" 
                                           {{ old('estado', 1) == 1 ? 'checked' : '' }}
                                           required
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Activo</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" 
                                           name="estado" 
                                           value="0"
                                           {{ old('estado') == 0 ? 'checked' : '' }}
                                           required
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Inactivo</span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-4">
                            <a href="{{ route('productos.index') }}" 
                               class="px-6 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                                </svg>
                                Guardar Producto
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection