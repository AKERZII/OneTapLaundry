<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - OneTapLaundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-card {
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            <!-- Card de Login -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden login-card">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-8 text-center">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tshirt text-3xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold mb-2">🏪 OneTapLaundry</h1>
                    <p class="text-blue-100">Sistema de gestión para tintorerías</p>
                </div>
                
                <!-- Mensajes -->
                <div class="px-8 pt-6">
                    @if(session('success'))
                        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    @if(session('info'))
                        <div class="mb-4 p-3 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            {{ session('info') }}
                        </div>
                    @endif
                </div>
                
                <!-- Formulario -->
                <div class="p-8">
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-envelope mr-2"></i>Email
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   required 
                                   autofocus
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   placeholder="tu@email.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-lock mr-2"></i>Contraseña
                            </label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   placeholder="••••••••">
                        </div>
                        
                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="remember" 
                                   name="remember"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 text-sm text-gray-600">
                                Recordar sesión
                            </label>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transform hover:-translate-y-1 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
                        </button>
                    </form>
                    
                    <!-- Usuario de prueba -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <h3 class="font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-user-secret mr-2"></i>Usuario de prueba
                        </h3>
                        <p class="text-sm text-gray-600 mb-1">
                            <span class="font-medium">Email:</span> admin@tintoreria.com
                        </p>
                        <p class="text-sm text-gray-600">
                            <span class="font-medium">Password:</span> password123
                        </p>
                    </div>
                    
                    <!-- Enlaces adicionales -->
                    <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                        <a href="{{ url('/registro-rapido') }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium text-sm inline-flex items-center">
                            <i class="fas fa-user-plus mr-2"></i>Crear nueva cuenta
                        </a>
                        
                        <span class="mx-2 text-gray-400">•</span>
                        
                        <a href="{{ url('/crear-admin') }}" 
                           class="text-purple-600 hover:text-purple-800 font-medium text-sm inline-flex items-center">
                            <i class="fas fa-wrench mr-2"></i>Crear usuario admin
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-6 text-center text-white text-sm">
                <p>© {{ date('Y') }} OneTapLaundry. Todos los derechos reservados.</p>
                <p class="mt-1 text-white/80">Sistema de gestión profesional para tintorerías</p>
            </div>
        </div>
    </div>
</body>
</html>