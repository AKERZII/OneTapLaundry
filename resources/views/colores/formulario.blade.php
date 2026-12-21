@extends('layouts.app')
@section('titulo', 'Nuevo color')

@section('contenido')
<div class="admin-main">
    <div class="form-page is-narrow">
        <a href="{{ route('colores.index') }}" class="back-link">← Volver a colores</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Catálogo</span>
                <h1>Nuevo color</h1>
                <p>Registra un color con su código hexadecimal.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('colores.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="nombre">Nombre <span class="req">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required maxlength="100" class="input @error('nombre') has-error @enderror" placeholder="Ej. Azul marino">
                        @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="codigo_hex">Código hexadecimal</label>
                        <input type="text" id="codigo_hex" name="codigo_hex" value="{{ old('codigo_hex') }}" maxlength="7" class="input @error('codigo_hex') has-error @enderror" placeholder="#1E3A8A" style="font-family: 'IBM Plex Mono', monospace;">
                        <span class="hint">Formato de 3 o 6 dígitos (opcional).</span>
                        @error('codigo_hex') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <span class="label">Estado <span class="req">*</span></span>
                        <div class="radio-row">
                            <label class="radio-pill"><input type="radio" name="estado" value="1" {{ old('estado', '1') == '1' ? 'checked' : '' }} required> Activo</label>
                            <label class="radio-pill"><input type="radio" name="estado" value="0" {{ old('estado') === '0' ? 'checked' : '' }} required> Inactivo</label>
                        </div>
                        @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('colores.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar color</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
