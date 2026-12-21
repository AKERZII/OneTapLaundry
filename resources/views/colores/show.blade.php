@extends('layouts.app')
@section('titulo', $color->nombre)

@section('contenido')
<div class="admin-main">
    <div class="form-page is-narrow">
        <a href="{{ route('colores.index') }}" class="back-link">← Volver a colores</a>
        <div class="page-head">
            <div>
                <span class="eyebrow">Color #{{ $color->id }}</span>
                <h1>{{ $color->nombre }}</h1>
                <p>Detalle del color registrado.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('colores.edit', $color->id) }}" class="btn btn-gold">Editar</a>
                <a href="{{ route('colores.index') }}" class="btn btn-line">Volver</a>
            </div>
        </div>

        <div class="panel">
            <div class="panel-body">
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
                    <span class="color-swatch-lg" style="background-color: {{ $color->codigo_hex ?: '#e3dccf' }}"></span>
                    <div>
                        <span class="eyebrow">Vista previa</span>
                        <div style="font-family: 'Fraunces', Georgia, serif; font-size: 28px; font-weight: 600; margin-top: 6px;">{{ $color->nombre }}</div>
                    </div>
                </div>
                <dl class="detail-list">
                    <div><dt>ID</dt><dd>#{{ $color->id }}</dd></div>
                    <div><dt>Código hex</dt><dd><span class="tag-code" style="font-size: 14px;">{{ $color->codigo_hex ?: 'No definido' }}</span></dd></div>
                    <div>
                        <dt>Estado</dt>
                        <dd><span class="status {{ $color->estado ? 'is-on' : 'is-off' }}"><i></i>{{ $color->estado_texto }}</span></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
