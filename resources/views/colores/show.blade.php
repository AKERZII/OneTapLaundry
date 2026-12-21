@extends('layouts.app')

@section('titulo', 'Detalle de Color')

@section('contenido')
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $color->nombre }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Detalle del color #{{ $color->id }}.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('colores.edit', $color->id) }}" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-xl">Editar</a>
                <a href="{{ route('colores.index') }}" class="px-5 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl">Volver</a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
            <div class="flex items-center gap-6 mb-8">
                <span class="inline-block w-20 h-20 rounded-2xl border-4 border-gray-200 dark:border-gray-600 shadow-md" style="background-color: {{ $color->codigo_hex ?: '#e5e7eb' }}"></span>
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Vista previa</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $color->nombre }}</p>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">ID</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">#{{ $color->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Código Hex</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white font-mono">{{ $color->codigo_hex ?: 'No definido' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Estado</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $color->estado ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                            {{ $color->estado_texto }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</section>
@endsection
