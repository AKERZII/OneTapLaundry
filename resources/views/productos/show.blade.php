@extends('layouts.app')
@section('titulo', $producto->nombre)

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('productos.index') }}" class="back-link">← Volver a productos</a>
        <div class="page-head">
            <div>
                <span class="eyebrow">Producto #{{ $producto->id }}</span>
                <h1>{{ $producto->nombre }}</h1>
                <p>Ficha del producto, precio e inventario.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-gold">Editar</a>
                <a href="{{ route('productos.index') }}" class="btn btn-line">Volver</a>
            </div>
        </div>

        <div class="panel" style="margin-bottom: 18px;">
            <div class="upload-grid" style="gap: 0; grid-template-columns: repeat(3, 1fr);">
                @foreach([1, 2, 3] as $n)
                    <img src="{{ $producto->{'imagen'.$n.'_url'} }}" alt="Imagen {{ $n }} de {{ $producto->nombre }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block;">
                @endforeach
            </div>
        </div>

        <div class="detail-grid-2">
            <div class="panel">
                <div class="panel-body">
                    <dl class="detail-list">
                        <div><dt>Categoría</dt><dd>{{ $producto->categoria->nombre ?? 'N/A' }}</dd></div>
                        <div><dt>Tipo de prenda</dt><dd>{{ $producto->tipoPrenda->nombre ?? 'N/A' }}</dd></div>
                        <div><dt>Tipo de servicio</dt><dd>{{ $producto->tipoServicio->nombre ?? 'Sin especificar' }}</dd></div>
                        <div><dt>Estado</dt><dd><span class="status {{ $producto->estado ? 'is-on' : 'is-off' }}"><i></i>{{ $producto->estado_texto }}</span></dd></div>
                    </dl>
                </div>
            </div>

            <div class="panel">
                <div class="panel-body">
                    <dl class="detail-list">
                        <div><dt>Precio</dt><dd>{{ $producto->precio_formateado }}</dd></div>
                        <div><dt>Descuento</dt><dd>{{ $producto->descuento > 0 ? $producto->descuento_formateado : 'Sin descuento' }}</dd></div>
                        <div><dt>Existencia</dt><dd>{{ $producto->existencia }}</dd></div>
                    </dl>
                    <div style="margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--line);">
                        <span class="eyebrow">Descripción</span>
                        <p style="margin-top: 10px; color: var(--muted); font-size: 15px; line-height: 1.65;">{{ $producto->descripcion ?: 'Sin descripción.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
