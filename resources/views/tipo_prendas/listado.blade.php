@extends('layouts.app')
@section('titulo', 'Tipos de prenda')

@section('contenido')
<div class="admin-main">
    <div class="page-head">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h1>Tipos de prenda</h1>
            <p>Prendas que se atienden en la tintorería.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('tipo-prendas.create') }}" class="btn btn-gold">Nuevo tipo de prenda</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="panel">
        @if($tipoPrendas->count() > 0)
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Productos</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tipoPrendas as $tipoPrenda)
                            <tr>
                                <td class="tag-code">#{{ $tipoPrenda->id }}</td>
                                <td><span class="cell-main">{{ $tipoPrenda->nombre }}</span></td>
                                <td>{{ $tipoPrenda->productos()->count() }}</td>
                                <td>
                                    <span class="status {{ $tipoPrenda->estado ? 'is-on' : 'is-off' }}">
                                        <i></i>{{ $tipoPrenda->estado_texto }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('tipo-prendas.show', $tipoPrenda->id) }}" class="link-action">Ver</a>
                                        <a href="{{ route('tipo-prendas.edit', $tipoPrenda->id) }}" class="link-action is-muted">Editar</a>
                                        <form action="{{ route('tipo-prendas.destroy', $tipoPrenda->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-action is-danger" onclick="return confirm('¿Eliminar este tipo de prenda?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">Todavía no hay tipos de prenda registrados.</div>
        @endif
    </div>
</div>
@endsection
