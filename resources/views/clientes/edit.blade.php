@extends('layouts.app')
@section('titulo', 'Editar cliente')

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('clientes.index') }}" class="back-link">← Volver a clientes</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Cliente #{{ $cliente->id }}</span>
                <h1>Editar cliente</h1>
                <p>Actualiza los datos de contacto. La foto es opcional; si no eliges una nueva se conserva la actual.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="nombres">Nombres <span class="req">*</span></label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $cliente->nombres) }}" required maxlength="100" class="input @error('nombres') has-error @enderror">
                        @error('nombres') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="apellidos">Apellidos <span class="req">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}" required maxlength="100" class="input @error('apellidos') has-error @enderror">
                        @error('apellidos') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="correo">Correo electrónico <span class="req">*</span></label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo', $cliente->correo) }}" required maxlength="150" class="input @error('correo') has-error @enderror">
                        @error('correo') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" maxlength="20" class="input">
                        @error('telefono') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" maxlength="255" class="input">
                        @error('direccion') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="imagen">Foto del cliente</label>
                        <div class="upload-preview">
                            <img id="avatarPreview" src="{{ $cliente->avatar_url }}" alt="{{ $cliente->nombre_completo }}" class="thumb-md">
                            <div style="flex: 1; min-width: 200px;">
                                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/jpg">
                                <div class="hint" style="margin-top: 6px;">JPG o PNG, máximo 2 MB. Déjalo vacío para conservar la foto actual.</div>
                                @error('imagen') <div class="error-text">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('clientes.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById('imagen');
    const preview = document.getElementById('avatarPreview');
    if (input && preview) {
        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (file) preview.src = URL.createObjectURL(file);
        });
    }
</script>
@endsection
