@extends('layouts.app')
@section('titulo', 'Editar color')

@section('contenido')
<div class="admin-main">
    <div class="form-page is-narrow">
        <a href="{{ route('colores.index') }}" class="back-link">← Volver a colores</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Color #{{ $color->id }}</span>
                <h1>Editar color</h1>
                <p>Actualiza el nombre, el código o el estado.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('colores.update', $color->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="nombre">Nombre <span class="req">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $color->nombre) }}" required maxlength="100" class="input @error('nombre') has-error @enderror">
                        @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="codigo_hex">Código hexadecimal</label>
                        <input type="text" id="codigo_hex" name="codigo_hex" value="{{ old('codigo_hex', $color->codigo_hex) }}" maxlength="7" class="input @error('codigo_hex') has-error @enderror" placeholder="#1E3A8A" style="font-family: 'IBM Plex Mono', monospace;">
                        @error('codigo_hex') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <span class="label">Estado <span class="req">*</span></span>
                        <div class="radio-row">
                            <label class="radio-pill"><input type="radio" name="estado" value="1" {{ old('estado', $color->estado) == 1 ? 'checked' : '' }} required> Activo</label>
                            <label class="radio-pill"><input type="radio" name="estado" value="0" {{ old('estado', $color->estado) == 0 ? 'checked' : '' }} required> Inactivo</label>
                        </div>
                        @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('colores.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
