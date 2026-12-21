@extends('layouts.app')

@section('titulo', 'Editar Color')

@section('contenido')
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Editar Color</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Actualiza el color #{{ $color->id }}.</p>
            </div>
            <a href="{{ route('colores.index') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-pink-600">← Volver al listado</a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
            @if($errors->any())
                <div class="mb-6 bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-4 rounded-r-lg text-sm text-red-700 dark:text-red-300">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('colores.update', $color->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="nombre" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $color->nombre) }}" required maxlength="100"
                           class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-pink-500">
                </div>

                <div>
                    <label for="codigo_hex" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Código Hexadecimal</label>
                    <div class="flex items-center gap-4">
                        <span class="inline-block w-10 h-10 rounded-full border-2 border-gray-200 dark:border-gray-600 shadow-sm shrink-0" style="background-color: {{ $color->codigo_hex ?: '#e5e7eb' }}"></span>
                        <input type="text" id="codigo_hex" name="codigo_hex" value="{{ old('codigo_hex', $color->codigo_hex) }}" maxlength="7"
                               class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-mono focus:outline-none focus:ring-2 focus:ring-pink-500"
                               placeholder="#1E3A8A">
                    </div>
                </div>

                <div>
                    <span class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Estado <span class="text-red-500">*</span></span>
                    <div class="flex items-center space-x-6">
                        <label class="flex items-center p-3 bg-white dark:bg-gray-700 rounded-xl border-2 border-green-200 dark:border-green-800 cursor-pointer">
                            <input type="radio" name="estado" value="1" {{ old('estado', $color->estado) == 1 ? 'checked' : '' }} required class="h-5 w-5 text-green-600">
                            <span class="ml-2 text-gray-700 dark:text-gray-300 font-medium">Activo</span>
                        </label>
                        <label class="flex items-center p-3 bg-white dark:bg-gray-700 rounded-xl border-2 border-red-200 dark:border-red-800 cursor-pointer">
                            <input type="radio" name="estado" value="0" {{ old('estado', $color->estado) == 0 ? 'checked' : '' }} required class="h-5 w-5 text-red-600">
                            <span class="ml-2 text-gray-700 dark:text-gray-300 font-medium">Inactivo</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('colores.index') }}" class="px-6 py-3 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl">Cancelar</a>
                    <button type="submit" class="px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl">Actualizar Color</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
