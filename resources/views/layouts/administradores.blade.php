[file name]: administradores.blade.php
@extends('layouts.app')

@section('titulo', 'Nuestro Equipo')

@section('contenido')

<section class="py-12 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Nuestro Equipo de Administración
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Conoce al equipo que trabaja detrás de escena para garantizar el mejor servicio en nuestra tintorería
            </p>
        </div>

        <!-- Grid de miembros -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Administrador Principal -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                        <img class="w-32 h-32 rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-md"
                            src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                            alt="Juan Pablo Garibay Ramírez">
                        <div class="flex-1 text-center sm:text-left">
                            <div class="flex items-center justify-center sm:justify-start gap-2 mb-2">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                    Juan Pablo Garibay Ramírez
                                </h3>
                                <span class="inline-flex items-center gap-1 py-1 px-3 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                                    </svg>
                                    Admin Principal
                                </span>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Responsable de la gestión general del sistema, control de usuarios y configuración de la plataforma.
                            </p>
                            <div class="flex items-center justify-center sm:justify-start text-sm text-gray-500 dark:text-gray-400">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                juan.garibay@tintoreria.com
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Administrador -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                        <img class="w-32 h-32 rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-md"
                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                            alt="Isaac Daniel Plascencia Guzmán">
                        <div class="flex-1 text-center sm:text-left">
                            <div class="flex items-center justify-center sm:justify-start gap-2 mb-2">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                    Isaac Daniel Plascencia Guzmán
                                </h3>
                                <span class="inline-flex items-center py-1 px-3 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                    Administrador
                                </span>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Encargado de la supervisión técnica, mantenimiento del sistema y apoyo en la toma de decisiones estratégicas.
                            </p>
                            <div class="flex items-center justify-center sm:justify-start text-sm text-gray-500 dark:text-gray-400">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                isaac.plascencia@tintoreria.com
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Moderadora -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                        <img class="w-32 h-32 rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-md"
                            src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                            alt="Andrea Martínez Ríos">
                        <div class="flex-1 text-center sm:text-left">
                            <div class="flex items-center justify-center sm:justify-start gap-2 mb-2">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                    Andrea Martínez Ríos
                                </h3>
                                <span class="inline-flex items-center py-1 px-3 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300">
                                    Moderadora
                                </span>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Apoya en la moderación de contenido, verificación de actividades y atención al cliente dentro del sistema.
                            </p>
                            <div class="flex items-center justify-center sm:justify-start text-sm text-gray-500 dark:text-gray-400">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                andrea.martinez@tintoreria.com
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Información adicional -->
        <div class="mt-16 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl p-8">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    ¿Necesitas contactar al equipo de administración?
                </h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6 max-w-2xl mx-auto">
                    Para consultas técnicas, problemas con la plataforma o sugerencias, nuestro equipo está disponible para ayudarte.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="mailto:soporte@tintoreria.com" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                        Contactar por correo
                    </a>
                    <a href="tel:3327851419" 
                       class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                        Llamar al soporte
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection