@extends('layouts.app')

@section('titulo', 'Nuevo Administrador')

@section('contenido')
<section class="py-12 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                        Nuevo Administrador
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Registra un nuevo miembro del equipo administrativo
                    </p>
                </div>
                <a href="{{ route('administradores.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Volver
                </a>
            </div>
        </div>

        <!-- Formulario -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <!-- Mensajes de error -->
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <strong class="font-bold">¡Hay errores en el formulario!</strong>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Mensaje de éxito -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('administradores.store') }}" method="POST" id="formAdmin">
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- Información Personal -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Nombres -->
                            <div>
                                <label for="nombres" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Nombres *
                                </label>
                                <input type="text" 
                                       id="nombres" 
                                       name="nombres" 
                                       value="{{ old('nombres') }}"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="Ingresa los nombres">
                                @error('nombres')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Apellidos -->
                            <div>
                                <label for="apellidos" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Apellidos *
                                </label>
                                <input type="text" 
                                       id="apellidos" 
                                       name="apellidos" 
                                       value="{{ old('apellidos') }}"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="Ingresa los apellidos">
                                @error('apellidos')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Información de Cuenta -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Correo -->
                            <div>
                                <label for="correo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Correo Electrónico *
                                </label>
                                <input type="email" 
                                       id="correo" 
                                       name="correo" 
                                       value="{{ old('correo') }}"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="admin@tintoreria.com">
                                @error('correo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Usuario -->
                            <div>
                                <label for="usuario" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Nombre de Usuario *
                                </label>
                                <input type="text" 
                                       id="usuario" 
                                       name="usuario" 
                                       value="{{ old('usuario') }}"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="Nombre de usuario único">
                                @error('usuario')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="contraseña" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Contraseña *
                                </label>
                                <input type="password" 
                                       id="contraseña" 
                                       name="contraseña" 
                                       required
                                       minlength="8"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="•••••••• (mínimo 8 caracteres)">
                                @error('contraseña')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="confirmar_contraseña" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Confirmar Contraseña *
                                </label>
                                <input type="password" 
                                       id="confirmar_contraseña" 
                                       name="confirmar_contraseña" 
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       placeholder="••••••••">
                                @error('confirmar_contraseña')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Rol y Estado -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Rol -->
                            <div>
                                <label for="rol" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Rol *
                                </label>
                                <select id="rol" 
                                        name="rol"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="">Selecciona un rol</option>
                                    <option value="Admin Principal" {{ old('rol') == 'Admin Principal' ? 'selected' : '' }}>Admin Principal</option>
                                    <option value="Administrador" {{ old('rol') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                    <option value="Moderador" {{ old('rol') == 'Moderador' ? 'selected' : '' }}>Moderador</option>
                                    <option value="Soporte Técnico" {{ old('rol') == 'Soporte Técnico' ? 'selected' : '' }}>Soporte Técnico</option>
                                </select>
                                @error('rol')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Estado *
                                </label>
                                <div class="flex items-center space-x-6">
                                    <label class="flex items-center">
                                        <input type="radio" 
                                               name="estado" 
                                               value="1" 
                                               {{ old('estado', '1') == '1' ? 'checked' : '' }}
                                               required
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">Activo</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" 
                                               name="estado" 
                                               value="0"
                                               {{ old('estado') == '0' ? 'checked' : '' }}
                                               required
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">Inactivo</span>
                                    </label>
                                </div>
                                @error('estado')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-4">
                            <a href="{{ route('administradores.index') }}" 
                               class="px-6 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                </svg>
                                Crear Administrador
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-6">
            <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-2">
                <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                Notas importantes
            </h3>
            <ul class="text-sm text-blue-700 dark:text-blue-400 space-y-1">
                <li>• Todos los campos marcados con * son obligatorios</li>
                <li>• La contraseña debe tener al menos 8 caracteres</li>
                <li>• El nombre de usuario debe ser único en el sistema</li>
                <li>• El correo electrónico debe ser único en el sistema</li>
                <li>• Asegúrate de que las contraseñas coincidan</li>
            </ul>
        </div>
    </div>
</section>

<!-- Script para validación de contraseñas -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formAdmin');
    const password = document.getElementById('contraseña');
    const confirmPassword = document.getElementById('confirmar_contraseña');
    
    form.addEventListener('submit', function(event) {
        // Validar que las contraseñas coincidan
        if (password.value !== confirmPassword.value) {
            event.preventDefault();
            alert('Las contraseñas no coinciden. Por favor, verifica.');
            confirmPassword.focus();
            return false;
        }
        
        // Validar longitud de contraseña
        if (password.value.length < 8) {
            event.preventDefault();
            alert('La contraseña debe tener al menos 8 caracteres.');
            password.focus();
            return false;
        }
        
        return true;
    });
    
    // Validación en tiempo real
    confirmPassword.addEventListener('input', function() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Las contraseñas no coinciden');
        } else {
            confirmPassword.setCustomValidity('');
        }
    });
});
</script>
@endsection