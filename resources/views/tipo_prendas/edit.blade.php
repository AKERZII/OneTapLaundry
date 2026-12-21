@extends('layouts.app')
@section('titulo', 'Editar tipo de prenda')

@section('contenido')
<div class="admin-main">
    <div class="form-page is-narrow">
        <a href="{{ route('tipo-prendas.index') }}" class="back-link">← Volver a tipos de prenda</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Tipo de prenda #{{ $tipoPrenda->id }}</span>
                <h1>Editar tipo de prenda</h1>
                <p>Actualiza el nombre o el estado.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('tipo-prendas.update', $tipoPrenda->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field full">
                        <label class="label" for="nombre">Nombre <span class="req">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $tipoPrenda->nombre) }}" required maxlength="100" class="input @error('nombre') has-error @enderror">
                        @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <span class="label">Estado <span class="req">*</span></span>
                        <div class="radio-row">
                            <label class="radio-pill"><input type="radio" name="estado" value="1" {{ old('estado', $tipoPrenda->estado) == 1 ? 'checked' : '' }} required> Activo</label>
                            <label class="radio-pill"><input type="radio" name="estado" value="0" {{ old('estado', $tipoPrenda->estado) == 0 ? 'checked' : '' }} required> Inactivo</label>
                        </div>
                        @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('tipo-prendas.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
