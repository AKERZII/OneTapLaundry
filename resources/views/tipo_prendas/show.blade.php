@extends('layouts.app')

@section('titulo', 'Detalle de Tipo de Prenda')

@section('contenido')
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $tipoPrenda->nombre }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Detalle del tipo de prenda #{{ $tipoPrenda->id }}.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('tipo-prendas.edit', $tipoPrenda->id) }}" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-xl">Editar</a>
                <a href="{{ route('tipo-prendas.index') }}" class="px-5 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl">Volver</a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">ID</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">#{{ $tipoPrenda->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nombre</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $tipoPrenda->nombre }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Estado</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $tipoPrenda->estado ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                            {{ $tipoPrenda->estado_texto }}
                        </span>
                    </dd>
                </div>
            </dl>

            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Productos con esta prenda ({{ $tipoPrenda->productos->count() }})</h2>
                @if($tipoPrenda->productos->count() > 0)
                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($tipoPrenda->productos as $producto)
                            <li class="py-3 flex items-center justify-between">
                                <span class="text-gray-800 dark:text-gray-200">{{ $producto->nombre }}</span>
                                <a href="{{ route('productos.show', $producto->id) }}" class="text-sm text-purple-600 dark:text-purple-400 hover:underline">Ver producto</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 dark:text-gray-400">Todavía no hay productos asociados a este tipo de prenda.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
