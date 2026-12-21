@extends('layouts.app')
@section('titulo', 'Colores')

@section('contenido')
<div class="admin-main">
    <div class="page-head">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h1>Colores</h1>
            <p>Colores disponibles para prendas y tratamientos.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('colores.create') }}" class="btn btn-gold">Nuevo color</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="panel">
        @if($colores->count() > 0)
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Muestra</th>
                            <th>Nombre</th>
                            <th>Código hex</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($colores as $color)
                            <tr>
                                <td class="tag-code">#{{ $color->id }}</td>
                                <td><span class="color-swatch" style="background-color: {{ $color->codigo_hex ?: '#e3dccf' }}"></span></td>
                                <td><span class="cell-main">{{ $color->nombre }}</span></td>
                                <td><span class="tag-code">{{ $color->codigo_hex ?: '—' }}</span></td>
                                <td>
                                    <span class="status {{ $color->estado ? 'is-on' : 'is-off' }}">
                                        <i></i>{{ $color->estado_texto }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('colores.show', $color->id) }}" class="link-action">Ver</a>
                                        <a href="{{ route('colores.edit', $color->id) }}" class="link-action is-muted">Editar</a>
                                        <form action="{{ route('colores.destroy', $color->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-action is-danger" onclick="return confirm('¿Eliminar este color?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">Todavía no hay colores registrados.</div>
        @endif
    </div>
</div>
@endsection
