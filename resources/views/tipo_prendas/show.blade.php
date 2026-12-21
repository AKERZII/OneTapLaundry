@extends('layouts.app')
@section('titulo', $tipoPrenda->nombre)

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('tipo-prendas.index') }}" class="back-link">← Volver a tipos de prenda</a>
        <div class="page-head">
            <div>
                <span class="eyebrow">Tipo de prenda #{{ $tipoPrenda->id }}</span>
                <h1>{{ $tipoPrenda->nombre }}</h1>
                <p>Detalle del tipo de prenda y productos asociados.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('tipo-prendas.edit', $tipoPrenda->id) }}" class="btn btn-gold">Editar</a>
                <a href="{{ route('tipo-prendas.index') }}" class="btn btn-line">Volver</a>
            </div>
        </div>

        <div class="panel">
            <div class="panel-body">
                <dl class="detail-list">
                    <div><dt>ID</dt><dd>#{{ $tipoPrenda->id }}</dd></div>
                    <div><dt>Nombre</dt><dd>{{ $tipoPrenda->nombre }}</dd></div>
                    <div>
                        <dt>Estado</dt>
                        <dd><span class="status {{ $tipoPrenda->estado ? 'is-on' : 'is-off' }}"><i></i>{{ $tipoPrenda->estado_texto }}</span></dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="panel" style="margin-top: 18px;">
            <div class="panel-head">
                <h2 class="panel-title" style="margin: 0;">Productos con esta prenda ({{ $tipoPrenda->productos->count() }})</h2>
            </div>
            <div class="panel-body" style="padding-top: 6px;">
                @if($tipoPrenda->productos->count() > 0)
                    <ul class="related-list">
                        @foreach($tipoPrenda->productos as $producto)
                            <li>
                                <span>{{ $producto->nombre }}</span>
                                <a href="{{ route('productos.show', $producto->id) }}" class="link-action">Ver producto →</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p style="color: var(--muted); font-size: 14px;">Todavía no hay productos asociados a este tipo de prenda.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
