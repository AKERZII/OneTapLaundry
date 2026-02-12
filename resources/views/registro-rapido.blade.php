<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Rápido - OneTapLaundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen font-sans">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">
            <!-- Botón volver -->
            <a href="{{ url('/login') }}" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
                <i class="fas fa-arrow-left mr-2"></i> Volver al login
            </a>
            
            <!-- Card de Registro -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-plus text-2xl text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800">Crear Cuenta Rápida</h1>
                    <p class="text-gray-600 mt-2">Comienza a usar el sistema en segundos</p>
                </div>
                
                <!-- Mensajes -->
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center text-red-700 mb-2">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="font-medium">Por favor corrige los siguientes errores:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm text-red-600">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- Formulario -->
                <form method="POST" action="{{ url('/registro-rapido') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Nombre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user mr-2"></i>Nombre completo
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="Ej: Juan Pérez">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope mr-2"></i>Correo electrónico
                        </label>
                        <input type="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="tu@email.com">
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2"></i>Contraseña
                        </label>
                        <input type="password" 
                               name="password" 
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="Mínimo 6 caracteres">
                    </div>
                    
                    <!-- Confirmar Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2"></i>Confirmar contraseña
                        </label>
                        <input type="password" 
                               name="password_confirmation" 
                               required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="Repite la contraseña">
                    </div>
                    
                    <!-- Botón -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-green-600 hover:to-green-700 transform hover:-translate-y-1 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-check-circle mr-2"></i>Crear cuenta
                    </button>
                </form>
                
                <!-- Información -->
                <div class="mt-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h4 class="font-medium text-blue-800 mb-2 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>Información importante
                    </h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li><i class="fas fa-check-circle mr-2 text-green-500"></i>Esta cuenta será de tipo administrador</li>
                        <li><i class="fas fa-check-circle mr-2 text-green-500"></i>Tendrás acceso a todas las funcionalidades</li>
                        <li><i class="fas fa-check-circle mr-2 text-green-500"></i>Puedes cambiar la contraseña después</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>