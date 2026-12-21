@extends('layouts.app')
@section('titulo', $administrador->nombre_completo)

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('administradores.index') }}" class="back-link">← Volver a administradores</a>
        <div class="page-head">
            <div>
                <span class="eyebrow">Administrador #{{ $administrador->id }}</span>
                <h1>{{ $administrador->nombre_completo }}</h1>
                <p>Datos de la cuenta y permisos asignados.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('administradores.edit', $administrador->id) }}" class="btn btn-gold">Editar</a>
                <a href="{{ route('administradores.index') }}" class="btn btn-line">Volver</a>
            </div>
        </div>

        <div class="detail-grid-2">
            <div class="panel">
                <div class="panel-body" style="text-align: center;">
                    <img src="{{ $administrador->avatar_url }}" alt="{{ $administrador->nombre_completo }}" class="avatar-lg" style="margin: 0 auto;">
                    <div class="cell-main" style="margin-top: 14px; font-size: 16px;">{{ $administrador->nombre_completo }}</div>
                    <div class="cell-sub">{{ $administrador->rol }}</div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-body">
                    <dl class="detail-list">
                        <div><dt>Nombres</dt><dd>{{ $administrador->nombres }}</dd></div>
                        <div><dt>Apellidos</dt><dd>{{ $administrador->apellidos }}</dd></div>
                        <div><dt>Usuario</dt><dd><span class="tag-code" style="font-size: 14px;">{{ $administrador->usuario }}</span></dd></div>
                        <div><dt>Correo</dt><dd>{{ $administrador->correo }}</dd></div>
                        <div><dt>Rol</dt><dd>{{ $administrador->rol }}</dd></div>
                        <div>
                            <dt>Estado</dt>
                            <dd><span class="status {{ $administrador->estado ? 'is-on' : 'is-off' }}"><i></i>{{ $administrador->estado_texto }}</span></dd>
                        </div>
                        <div>
                            <dt>Google</dt>
                            <dd>{{ $administrador->hasGoogleAccount() ? 'Cuenta vinculada' : 'Sin vincular' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
