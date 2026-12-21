@extends('layouts.app')

@section('titulo', 'Listado de Colores')

@section('contenido')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200 text-sm font-medium mb-3">
                Catálogo
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">Colores</h1>
            <p class="text-gray-600 dark:text-gray-400">Colores disponibles para prendas y tratamientos.</p>
        </div>
        <a href="{{ route('colores.create') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-medium rounded-xl transition-all duration-300">
            + Nuevo Color
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 dark:bg-green-900/30 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
        @if($colores->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase">Muestra</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase">Código Hex</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase">Estado</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 dark:text-gray-300 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($colores as $color)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">#{{ $color->id }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-block w-8 h-8 rounded-full border-2 border-gray-200 dark:border-gray-600 shadow-sm" style="background-color: {{ $color->codigo_hex ?: '#e5e7eb' }}"></span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">{{ $color->nombre }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 font-mono">{{ $color->codigo_hex ?: '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $color->estado ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                        {{ $color->estado_texto }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium space-x-3">
                                    <a href="{{ route('colores.show', $color->id) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Ver</a>
                                    <a href="{{ route('colores.edit', $color->id) }}" class="text-amber-600 hover:text-amber-800 dark:text-amber-400">Editar</a>
                                    <form action="{{ route('colores.destroy', $color->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400" onclick="return confirm('¿Eliminar el color {{ $color->nombre }}?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">No hay colores registrados</h3>
                <p class="mt-2 text-gray-500 dark:text-gray-400">Agrega el primer color al catálogo.</p>
                <a href="{{ route('colores.create') }}" class="mt-6 inline-flex items-center px-6 py-3 bg-pink-600 hover:bg-pink-700 text-white font-medium rounded-xl">
                    Crear color
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
