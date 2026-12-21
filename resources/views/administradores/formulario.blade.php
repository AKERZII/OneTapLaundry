@extends('layouts.app')
@section('titulo', 'Nuevo administrador')

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('administradores.index') }}" class="back-link">← Volver a administradores</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Equipo</span>
                <h1>Nuevo administrador</h1>
                <p>Crea una cuenta de acceso al panel con su rol y contraseña inicial.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('administradores.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="nombres">Nombres <span class="req">*</span></label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" required maxlength="100" class="input @error('nombres') has-error @enderror">
                        @error('nombres') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="apellidos">Apellidos <span class="req">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" required maxlength="100" class="input @error('apellidos') has-error @enderror">
                        @error('apellidos') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="usuario">Usuario <span class="req">*</span></label>
                        <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" required maxlength="50" class="input @error('usuario') has-error @enderror" autocomplete="username">
                        @error('usuario') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="correo">Correo electrónico <span class="req">*</span></label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required maxlength="150" class="input @error('correo') has-error @enderror" autocomplete="email">
                        @error('correo') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="rol">Rol <span class="req">*</span></label>
                        <select id="rol" name="rol" required class="select @error('rol') has-error @enderror">
                            <option value="" disabled {{ old('rol') ? '' : 'selected' }}>Selecciona un rol</option>
                            @foreach(['Admin Principal', 'Administrador', 'Moderador', 'Soporte Técnico', 'Ventas', 'Logística'] as $rol)
                                <option value="{{ $rol }}" {{ old('rol') == $rol ? 'selected' : '' }}>{{ $rol }}</option>
                            @endforeach
                        </select>
                        @error('rol') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <span class="label">Estado <span class="req">*</span></span>
                        <div class="radio-row">
                            <label class="radio-pill"><input type="radio" name="estado" value="1" {{ old('estado', '1') == '1' ? 'checked' : '' }} required> Activo</label>
                            <label class="radio-pill"><input type="radio" name="estado" value="0" {{ old('estado') === '0' ? 'checked' : '' }} required> Inactivo</label>
                        </div>
                        @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="contraseña">Contraseña <span class="req">*</span></label>
                        <input type="password" id="contraseña" name="contraseña" required minlength="8" class="input @error('contraseña') has-error @enderror" autocomplete="new-password">
                        <span class="hint">Mínimo 8 caracteres.</span>
                        @error('contraseña') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="confirmar_contraseña">Confirmar contraseña <span class="req">*</span></label>
                        <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" required minlength="8" class="input @error('confirmar_contraseña') has-error @enderror" autocomplete="new-password">
                        @error('confirmar_contraseña') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="imagen">Foto del administrador <span class="req">*</span></label>
                        <div class="upload-preview">
                            <img id="avatarPreview" src="{{ asset('img/default-admin.png') }}" alt="Vista previa" class="thumb-md" onerror="this.style.visibility='hidden'">
                            <div style="flex: 1; min-width: 200px;">
                                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/jpg" required>
                                <div class="hint" style="margin-top: 6px;">JPG o PNG, máximo 2 MB.</div>
                                @error('imagen') <div class="error-text">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('administradores.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar administrador</button>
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
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.visibility = 'visible';
            }
        });
    }
</script>
@endsection
