@extends('layouts.app')

@section('titulo', 'Nuevo Cliente')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-10 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                    </svg>
                    Registro de Cliente
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 mb-2">
                    Nuevo Cliente
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Completa el formulario para registrar un nuevo cliente en el sistema
                </p>
            </div>
            <a href="{{ route('clientes.index') }}" 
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
                <form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div class="grid lg:grid-cols-3 gap-8">
                        <!-- Columna Izquierda: Datos personales -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Card Información Personal -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800">
                                <h3 class="text-xl font-bold text-blue-800 dark:text-blue-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    Información Personal
                                </h3>
                                
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="nombres" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Nombres <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                                </svg>
                                            </div>
                                            <input type="text" 
                                                   id="nombres" 
                                                   name="nombres" 
                                                   value="{{ old('nombres') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="Ej: Juan Carlos">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="apellidos" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Apellidos <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-blue-500 group-focus-within:text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                                </svg>
                                            </div>
                                            <input type="text" 
                                                   id="apellidos" 
                                                   name="apellidos" 
                                                   value="{{ old('apellidos') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all group-hover:border-blue-300"
                                                   placeholder="Ej: Pérez García">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Contacto -->
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800">
                                <h3 class="text-xl font-bold text-purple-800 dark:text-purple-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                    </svg>
                                    Información de Contacto
                                </h3>
                                
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="correo" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Correo Electrónico <span class="text-red-500 text-lg">*</span>
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-purple-500 group-focus-within:text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                                </svg>
                                            </div>
                                            <input type="email" 
                                                   id="correo" 
                                                   name="correo" 
                                                   value="{{ old('correo') }}"
                                                   required
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="ejemplo@correo.com">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="telefono" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                            Teléfono
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-purple-500 group-focus-within:text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                                </svg>
                                            </div>
                                            <input type="text" 
                                                   id="telefono" 
                                                   name="telefono"
                                                   value="{{ old('telefono') }}"
                                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all group-hover:border-purple-300"
                                                   placeholder="(33) 1234-5678">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Dirección -->
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-green-200 dark:border-green-800">
                                <h3 class="text-xl font-bold text-green-800 dark:text-green-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                    Dirección
                                </h3>
                                
                                <div>
                                    <textarea id="direccion" 
                                              name="direccion" 
                                              rows="4"
                                              class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all resize-none"
                                              placeholder="Calle, número, colonia, ciudad, código postal...">{{ old('direccion') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Foto del Cliente -->
                        <div class="lg:col-span-1">
                            <div class="bg-gradient-to-br from-yellow-50 to-amber-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-yellow-200 dark:border-yellow-800 sticky top-24">
                                <h3 class="text-xl font-bold text-yellow-800 dark:text-yellow-300 mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                    Foto del Cliente
                                </h3>
                                
                                <div class="space-y-6">
                                    <!-- Preview de imagen -->
                                    <div class="flex justify-center">
                                        <div id="imagePreview" class="relative w-48 h-48 rounded-2xl border-4 border-dashed border-yellow-300 dark:border-yellow-700 bg-gray-50 dark:bg-gray-600 flex items-center justify-center overflow-hidden transition-all duration-300 hover:border-yellow-500">
                                            <img id="previewImg" src="#" alt="Vista previa" class="hidden w-full h-full object-cover">
                                            <div id="previewPlaceholder" class="text-center p-4">
                                                <svg class="mx-auto h-16 w-16 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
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
                                            <div class="w-full px-4 py-3 bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-300 dark:border-yellow-700 rounded-xl text-yellow-700 dark:text-yellow-300 font-medium flex items-center justify-center group-hover:bg-yellow-100 dark:group-hover:bg-yellow-900/50 transition-all">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                </svg>
                                                Subir foto
                                            </div>
                                        </div>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            Formatos: JPG, PNG (Max. 2MB)
                                        </p>
                                    </div>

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
                                                    Se usará para identificar al cliente en el sistema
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
                        <a href="{{ route('clientes.index') }}" 
                           class="px-8 py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg text-center">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Guardar Cliente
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