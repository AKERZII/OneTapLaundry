@extends('layouts.app')
@section('titulo', $cliente->nombre_completo)

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('clientes.index') }}" class="back-link">← Volver a clientes</a>
        <div class="page-head">
            <div>
                <span class="eyebrow">Cliente #{{ $cliente->id }}</span>
                <h1>{{ $cliente->nombre_completo }}</h1>
                <p>Información de contacto registrada.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-gold">Editar</a>
                <a href="{{ route('clientes.index') }}" class="btn btn-line">Volver</a>
            </div>
        </div>

        <div class="detail-grid-2">
            <div class="panel">
                <div class="panel-body" style="text-align: center;">
                    <img src="{{ $cliente->avatar_url }}" alt="{{ $cliente->nombre_completo }}" class="avatar-lg" style="margin: 0 auto;">
                    <div class="cell-main" style="margin-top: 14px; font-size: 16px;">{{ $cliente->nombre_completo }}</div>
                    <div class="cell-sub" style="justify-content: center;">Cliente #{{ $cliente->id }}</div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-body">
                    <dl class="detail-list">
                        <div><dt>Nombres</dt><dd>{{ $cliente->nombres }}</dd></div>
                        <div><dt>Apellidos</dt><dd>{{ $cliente->apellidos }}</dd></div>
                        <div><dt>Correo</dt><dd>{{ $cliente->correo }}</dd></div>
                        <div><dt>Teléfono</dt><dd>{{ $cliente->telefono ?: 'Sin registrar' }}</dd></div>
                        <div><dt>Dirección</dt><dd>{{ $cliente->direccion ?: 'Sin registrar' }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
