@extends('layouts.app')
@section('titulo', 'Categorías')

@section('contenido')
<div class="admin-main">
    <div class="page-head">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h1>Categorías</h1>
            <p>Clasificación general de los productos y servicios.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('categorias.create') }}" class="btn btn-gold">Nueva categoría</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="panel">
        @if($categorias->count() > 0)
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
                        @foreach($categorias as $categoria)
                            <tr>
                                <td class="tag-code">#{{ $categoria->id }}</td>
                                <td><span class="cell-main">{{ $categoria->nombre }}</span></td>
                                <td>{{ $categoria->productos_count ?? $categoria->productos()->count() }}</td>
                                <td>
                                    <span class="status {{ $categoria->estado ? 'is-on' : 'is-off' }}">
                                        <i></i>{{ $categoria->estado_texto }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('categorias.show', $categoria->id) }}" class="link-action">Ver</a>
                                        <a href="{{ route('categorias.edit', $categoria->id) }}" class="link-action is-muted">Editar</a>
                                        <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-action is-danger" onclick="return confirm('¿Eliminar esta categoría?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">Todavía no hay categorías registradas.</div>
        @endif
    </div>
</div>
@endsection
