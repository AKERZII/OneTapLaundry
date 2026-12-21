@extends('layouts.app')
@section('titulo', $categoria->nombre)

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('categorias.index') }}" class="back-link">← Volver a categorías</a>
        <div class="page-head">
            <div>
                <span class="eyebrow">Categoría #{{ $categoria->id }}</span>
                <h1>{{ $categoria->nombre }}</h1>
                <p>Detalle de la categoría y productos asociados.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-gold">Editar</a>
                <a href="{{ route('categorias.index') }}" class="btn btn-line">Volver</a>
            </div>
        </div>

        <div class="panel">
            <div class="panel-body">
                <dl class="detail-list">
                    <div><dt>ID</dt><dd>#{{ $categoria->id }}</dd></div>
                    <div><dt>Nombre</dt><dd>{{ $categoria->nombre }}</dd></div>
                    <div>
                        <dt>Estado</dt>
                        <dd><span class="status {{ $categoria->estado ? 'is-on' : 'is-off' }}"><i></i>{{ $categoria->estado_texto }}</span></dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="panel" style="margin-top: 18px;">
            <div class="panel-head">
                <h2 class="panel-title" style="margin: 0;">Productos en esta categoría ({{ $categoria->productos->count() }})</h2>
            </div>
            <div class="panel-body" style="padding-top: 6px;">
                @if($categoria->productos->count() > 0)
                    <ul class="related-list">
                        @foreach($categoria->productos as $producto)
                            <li>
                                <span>{{ $producto->nombre }}</span>
                                <a href="{{ route('productos.show', $producto->id) }}" class="link-action">Ver producto →</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p style="color: var(--muted); font-size: 14px;">Todavía no hay productos asociados a esta categoría.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
