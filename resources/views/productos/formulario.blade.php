@extends('layouts.app')
@section('titulo', 'Nuevo producto')

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('productos.index') }}" class="back-link">← Volver a productos</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Catálogo</span>
                <h1>Nuevo producto</h1>
                <p>Registra el producto, su clasificación y tres imágenes para la galería.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field full">
                        <label class="label" for="nombre">Nombre <span class="req">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required maxlength="200" class="input @error('nombre') has-error @enderror" placeholder="Ej. Lavado de camisa">
                        @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="textarea @error('descripcion') has-error @enderror" placeholder="Qué incluye el servicio y cómo se entrega.">{{ old('descripcion') }}</textarea>
                        @error('descripcion') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="categoria_id">Categoría <span class="req">*</span></label>
                        <select id="categoria_id" name="categoria_id" required class="select @error('categoria_id') has-error @enderror">
                            <option value="" disabled {{ old('categoria_id') ? '' : 'selected' }}>Selecciona una categoría</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="tipo_prenda_id">Tipo de prenda <span class="req">*</span></label>
                        <select id="tipo_prenda_id" name="tipo_prenda_id" required class="select @error('tipo_prenda_id') has-error @enderror">
                            <option value="" disabled {{ old('tipo_prenda_id') ? '' : 'selected' }}>Selecciona un tipo</option>
                            @foreach($tipoPrendas as $tipoPrenda)
                                <option value="{{ $tipoPrenda->id }}" {{ old('tipo_prenda_id') == $tipoPrenda->id ? 'selected' : '' }}>{{ $tipoPrenda->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_prenda_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="tipo_servicio_id">Tipo de servicio</label>
                        <select id="tipo_servicio_id" name="tipo_servicio_id" class="select @error('tipo_servicio_id') has-error @enderror">
                            <option value="" {{ old('tipo_servicio_id') ? '' : 'selected' }}>Sin especificar</option>
                            @foreach($tipoServicios as $tipoServicio)
                                <option value="{{ $tipoServicio->id }}" {{ old('tipo_servicio_id') == $tipoServicio->id ? 'selected' : '' }}>{{ $tipoServicio->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_servicio_id') <span class="error-text">{{ $message }}</span> @enderror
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
                        <label class="label" for="precio">Precio (MXN) <span class="req">*</span></label>
                        <input type="number" id="precio" name="precio" value="{{ old('precio') }}" step="0.01" min="0" required class="input @error('precio') has-error @enderror" placeholder="0.00">
                        @error('precio') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="descuento">Descuento (%)</label>
                        <input type="number" id="descuento" name="descuento" value="{{ old('descuento', 0) }}" step="0.01" min="0" max="100" class="input @error('descuento') has-error @enderror">
                        @error('descuento') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="existencia">Existencia <span class="req">*</span></label>
                        <input type="number" id="existencia" name="existencia" value="{{ old('existencia') }}" min="0" required class="input @error('existencia') has-error @enderror" placeholder="0">
                        @error('existencia') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label">Imágenes del producto <span class="req">*</span></label>
                        <div class="upload-grid">
                            @foreach([1, 2, 3] as $n)
                                <div class="upload-box">
                                    <img data-preview="{{ $n }}" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300'%3E%3Crect width='400' height='300' fill='%23f1ece2'/%3E%3Ctext x='50%25' y='50%25' fill='%239d9a93' font-family='sans-serif' font-size='16' text-anchor='middle' dy='.35em'%3EImagen {{ $n }}%3C/text%3E%3C/svg%3E" alt="Vista previa imagen {{ $n }}">
                                    <input type="file" name="imagenes[]" accept="image/jpeg,image/png,image/jpg" required data-input="{{ $n }}">
                                </div>
                            @endforeach
                        </div>
                        <span class="hint">Exactamente 3 imágenes JPG o PNG, máximo 2 MB cada una.</span>
                        @error('imagenes') <span class="error-text">{{ $message }}</span> @enderror
                        @error('imagenes.*') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('productos.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('input[data-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const n = input.dataset.input;
            const preview = document.querySelector(`img[data-preview="${n}"]`);
            const file = input.files && input.files[0];
            if (file && preview) preview.src = URL.createObjectURL(file);
        });
    });
</script>
@endsection
