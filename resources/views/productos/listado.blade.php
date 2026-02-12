@extends('layouts.app')

@section('contenido')
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            Productos
        </h1>
        <a href="{{ route('productos.create') }}" 
           class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
            </svg>
            Nuevo Producto
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
        <table class="min-w-full border border-gray-200 dark:border-gray-700">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Nombre</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Descripción</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Precio</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Existencia</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Descuento</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Estado</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($productos as $prod)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                    <td class="px-4 py-3">{{ $prod->id }}</td>
                    <td class="px-4 py-3 font-medium">{{ $prod->nombre }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                        {{ Str::limit($prod->descripcion, 50) }}
                    </td>
                    <td class="px-4 py-3">
                        ${{ number_format($prod->precio, 2) }}
                    </td>
                    <td class="px-4 py-3">{{ $prod->existencia }}</td>
                    <td class="px-4 py-3">{{ $prod->descuento }}%</td>
                    <td class="px-4 py-3">
                        @if($prod->estado)
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                Activo
                            </span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">
                                Inactivo
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex space-x-2">
                            <a href="{{ route('productos.edit', $prod->id) }}" 
                               class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                </svg>
                            </a>
                            <form action="{{ route('productos.destroy', $prod->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                                        onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                        No hay productos registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection