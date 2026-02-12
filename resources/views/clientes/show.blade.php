@extends('layouts.app')

@section('titulo', 'Detalles del Cliente')

@section('contenido')
<section class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-8 text-center md:text-left md:flex md:items-center md:justify-between">
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200 text-sm font-medium mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                    </svg>
                    Detalles del Cliente
                </div>
                <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-2">
                    {{ $cliente->nombre_completo }}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Información completa del cliente #{{ $cliente->id }}
                </p>
            </div>
            <div class="mt-6 md:mt-0 flex space-x-3">
                <a href="{{ route('clientes.edit', $cliente->id) }}" 
                   class="inline-flex items-center px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Editar
                </a>
                <a href="{{ route('clientes.index') }}" 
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
                    <!-- Columna Izquierda: Foto -->
                    <div class="md:col-span-1">
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-blue-200 dark:border-blue-800 text-center">
                            <h3 class="text-lg font-bold text-blue-800 dark:text-blue-300 mb-4 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                </svg>
                                Foto del Cliente
                            </h3>
                            <div class="relative w-48 h-48 mx-auto rounded-2xl border-4 border-blue-300 dark:border-blue-700 overflow-hidden shadow-lg">
                                <img src="{{ $cliente->imagen_url }}" 
                                     alt="{{ $cliente->nombre_completo }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                                Cliente desde ID: {{ $cliente->id }}
                            </p>
                        </div>
                    </div>

                    <!-- Columna Derecha: Información -->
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
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $cliente->nombres }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Apellidos</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $cliente->apellidos }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Contacto -->
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-purple-200 dark:border-purple-800">
                            <h3 class="text-lg font-bold text-purple-800 dark:text-purple-300 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                Contacto
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Correo Electrónico</p>
                                    <p class="text-lg text-gray-900 dark:text-white">{{ $cliente->correo }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Teléfono</p>
                                    <p class="text-lg text-gray-900 dark:text-white">{{ $cliente->telefono ?? 'No registrado' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Dirección -->
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-2xl border-2 border-green-200 dark:border-green-800">
                            <h3 class="text-lg font-bold text-green-800 dark:text-green-300 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                Dirección
                            </h3>
                            
                            <div>
                                <p class="text-lg text-gray-900 dark:text-white whitespace-pre-line">
                                    {{ $cliente->direccion ?? 'No especificada' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection