@extends('layouts.app')
@section('titulo', 'Nuevo cliente')

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('clientes.index') }}" class="back-link">← Volver a clientes</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Gestión de clientes</span>
                <h1>Nuevo cliente</h1>
                <p>Captura los datos de contacto y una foto para identificar al cliente.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="nombres">Nombres <span class="req">*</span></label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" required maxlength="100" class="input @error('nombres') has-error @enderror" autocomplete="given-name">
                        @error('nombres') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="apellidos">Apellidos <span class="req">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" required maxlength="100" class="input @error('apellidos') has-error @enderror" autocomplete="family-name">
                        @error('apellidos') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="correo">Correo electrónico <span class="req">*</span></label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required maxlength="150" class="input @error('correo') has-error @enderror" autocomplete="email">
                        @error('correo') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="20" class="input" autocomplete="tel">
                        @error('telefono') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" maxlength="255" class="input" autocomplete="street-address">
                        @error('direccion') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="imagen">Foto del cliente <span class="req">*</span></label>
                        <div class="upload-preview">
                            <img id="avatarPreview" src="{{ asset('img/default-client.png') }}" alt="Vista previa" class="thumb-md" onerror="this.style.visibility='hidden'">
                            <div style="flex: 1; min-width: 200px;">
                                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/jpg" required class="@error('imagen') has-error @enderror">
                                <div class="hint" style="margin-top: 6px;">JPG o PNG, máximo 2 MB.</div>
                                @error('imagen') <div class="error-text">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('clientes.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar cliente</button>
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
