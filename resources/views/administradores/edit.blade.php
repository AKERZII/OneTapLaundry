@extends('layouts.app')
@section('titulo', 'Editar administrador')

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('administradores.index') }}" class="back-link">← Volver a administradores</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Administrador #{{ $administrador->id }}</span>
                <h1>Editar administrador</h1>
                <p>Deja la contraseña vacía si no quieres cambiarla. La foto actual se conserva si no eliges otra.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('administradores.update', $administrador->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="nombres">Nombres <span class="req">*</span></label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $administrador->nombres) }}" required maxlength="100" class="input @error('nombres') has-error @enderror">
                        @error('nombres') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="apellidos">Apellidos <span class="req">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $administrador->apellidos) }}" required maxlength="100" class="input @error('apellidos') has-error @enderror">
                        @error('apellidos') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="usuario">Usuario <span class="req">*</span></label>
                        <input type="text" id="usuario" name="usuario" value="{{ old('usuario', $administrador->usuario) }}" required maxlength="50" class="input @error('usuario') has-error @enderror">
                        @error('usuario') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="correo">Correo electrónico <span class="req">*</span></label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo', $administrador->correo) }}" required maxlength="150" class="input @error('correo') has-error @enderror">
                        @error('correo') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="rol">Rol <span class="req">*</span></label>
                        <select id="rol" name="rol" required class="select @error('rol') has-error @enderror">
                            @foreach(['Admin Principal', 'Administrador', 'Moderador', 'Soporte Técnico', 'Ventas', 'Logística'] as $rol)
                                <option value="{{ $rol }}" {{ old('rol', $administrador->rol) == $rol ? 'selected' : '' }}>{{ $rol }}</option>
                            @endforeach
                        </select>
                        @error('rol') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <span class="label">Estado <span class="req">*</span></span>
                        <div class="radio-row">
                            <label class="radio-pill"><input type="radio" name="estado" value="1" {{ old('estado', $administrador->estado) == 1 ? 'checked' : '' }} required> Activo</label>
                            <label class="radio-pill"><input type="radio" name="estado" value="0" {{ old('estado', $administrador->estado) == 0 ? 'checked' : '' }} required> Inactivo</label>
                        </div>
                        @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="contraseña">Nueva contraseña</label>
                        <input type="password" id="contraseña" name="contraseña" minlength="8" class="input @error('contraseña') has-error @enderror" autocomplete="new-password" placeholder="Opcional">
                        <span class="hint">Mínimo 8 caracteres.</span>
                        @error('contraseña') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="confirmar_contraseña">Confirmar contraseña</label>
                        <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" minlength="8" class="input @error('confirmar_contraseña') has-error @enderror" autocomplete="new-password" placeholder="Repite la nueva contraseña">
                        @error('confirmar_contraseña') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="imagen">Foto del administrador</label>
                        <div class="upload-preview">
                            <img id="avatarPreview" src="{{ $administrador->avatar_url }}" alt="{{ $administrador->nombre_completo }}" class="thumb-md">
                            <div style="flex: 1; min-width: 200px;">
                                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/jpg">
                                <div class="hint" style="margin-top: 6px;">JPG o PNG, máximo 2 MB. Déjalo vacío para conservar la foto actual.</div>
                                @error('imagen') <div class="error-text">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('administradores.index') }}" class="btn btn-line">Cancelar</a>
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
