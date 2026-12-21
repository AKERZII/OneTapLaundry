@extends('layouts.app')
@section('titulo', 'Editar producto')

@section('contenido')
<div class="admin-main">
    <div class="form-page">
        <a href="{{ route('productos.index') }}" class="back-link">← Volver a productos</a>
        <div class="page-head" style="margin-bottom: 18px;">
            <div>
                <span class="eyebrow">Producto #{{ $producto->id }}</span>
                <h1>Editar producto</h1>
                <p>Actualiza la información del producto. Las imágenes son opcionales.</p>
            </div>
        </div>

        <div class="form-cardx">
            @include('partials.flash')

            <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field full">
                        <label class="label" for="nombre">Nombre <span class="req">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required maxlength="200" class="input @error('nombre') has-error @enderror">
                        @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="label" for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="textarea @error('descripcion') has-error @enderror">{{ old('descripcion', $producto->descripcion) }}</textarea>
                        @error('descripcion') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="categoria_id">Categoría <span class="req">*</span></label>
                        <select id="categoria_id" name="categoria_id" required class="select @error('categoria_id') has-error @enderror">
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="tipo_prenda_id">Tipo de prenda <span class="req">*</span></label>
                        <select id="tipo_prenda_id" name="tipo_prenda_id" required class="select @error('tipo_prenda_id') has-error @enderror">
                            @foreach($tipoPrendas as $tipoPrenda)
                                <option value="{{ $tipoPrenda->id }}" {{ old('tipo_prenda_id', $producto->tipo_prenda_id) == $tipoPrenda->id ? 'selected' : '' }}>{{ $tipoPrenda->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_prenda_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="tipo_servicio_id">Tipo de servicio</label>
                        <select id="tipo_servicio_id" name="tipo_servicio_id" class="select @error('tipo_servicio_id') has-error @enderror">
                            <option value="" {{ old('tipo_servicio_id', $producto->tipo_servicio_id) ? '' : 'selected' }}>Sin especificar</option>
                            @foreach($tipoServicios as $tipoServicio)
                                <option value="{{ $tipoServicio->id }}" {{ old('tipo_servicio_id', $producto->tipo_servicio_id) == $tipoServicio->id ? 'selected' : '' }}>{{ $tipoServicio->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_servicio_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <span class="label">Estado <span class="req">*</span></span>
                        <div class="radio-row">
                            <label class="radio-pill"><input type="radio" name="estado" value="1" {{ old('estado', $producto->estado) == 1 ? 'checked' : '' }} required> Activo</label>
                            <label class="radio-pill"><input type="radio" name="estado" value="0" {{ old('estado', $producto->estado) == 0 ? 'checked' : '' }} required> Inactivo</label>
                        </div>
                        @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="precio">Precio (MXN) <span class="req">*</span></label>
                        <input type="number" id="precio" name="precio" value="{{ old('precio', $producto->precio) }}" step="0.01" min="0" required class="input @error('precio') has-error @enderror">
                        @error('precio') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="descuento">Descuento (%)</label>
                        <input type="number" id="descuento" name="descuento" value="{{ old('descuento', $producto->descuento) }}" step="0.01" min="0" max="100" class="input @error('descuento') has-error @enderror">
                        @error('descuento') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="label" for="existencia">Existencia <span class="req">*</span></label>
                        <input type="number" id="existencia" name="existencia" value="{{ old('existencia', $producto->existencia) }}" min="0" required class="input @error('existencia') has-error @enderror">
                        @error('existencia') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field full">
                        <span class="label">Imágenes actuales</span>
                        <div class="upload-grid">
                            @foreach([1, 2, 3] as $n)
                                <div class="upload-box">
                                    <img src="{{ $producto->{'imagen'.$n.'_url'} }}" alt="Imagen {{ $n }} de {{ $producto->nombre }}">
                                    <span>Imagen {{ $n }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="field full">
                        <label class="label" for="imagenes">Agregar imágenes nuevas</label>
                        <input type="file" id="imagenes" name="imagenes[]" accept="image/jpeg,image/png,image/jpg" multiple>
                        <span class="hint">Hasta 3 imágenes JPG o PNG, máximo 2 MB cada una. Si ya hay 3, puedes marcarlas para reemplazarlas.</span>
                        @error('imagenes') <span class="error-text">{{ $message }}</span> @enderror
                        @error('imagenes.*') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="field full">
                        <label class="check-line">
                            <input type="checkbox" name="reemplazar_imagenes" value="1" {{ old('reemplazar_imagenes') ? 'checked' : '' }}>
                            Reemplazar las tres imágenes actuales por las nuevas
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('productos.index') }}" class="btn btn-line">Cancelar</a>
                    <button type="submit" class="btn btn-ink">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
