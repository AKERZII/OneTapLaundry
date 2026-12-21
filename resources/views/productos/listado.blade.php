@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')
<div class="admin-main">
    <div class="page-head">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h1>Productos y servicios</h1>
            <p>Gestión del catálogo, precios, inventario y estado de cada producto.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('productos.create') }}" class="btn btn-gold">Nuevo producto</a>
        </div>
    </div>

    @include('partials.flash')

    @if($productos->count() > 0)
        <div class="kpi-grid" style="margin-bottom: 20px;">
            <div class="kpi">
                <span class="kpi-label">Total</span>
                <span class="kpi-num">{{ $productos->count() }}</span>
            </div>
            <div class="kpi">
                <span class="kpi-label">Activos</span>
                <span class="kpi-num">{{ $productos->where('estado', 1)->count() }}</span>
            </div>
            <div class="kpi">
                <span class="kpi-label">Valor inventario</span>
                <span class="kpi-num" style="font-size: 28px;">${{ number_format($productos->sum(function ($p) { return $p->precio * $p->existencia; }), 0) }}</span>
            </div>
            <div class="kpi">
                <span class="kpi-label">Con descuento</span>
                <span class="kpi-num">{{ $productos->where('descuento', '>', 0)->count() }}</span>
            </div>
        </div>

        <div class="panel">
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Tipo de prenda</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                            <tr>
                                <td class="tag-code">#{{ $producto->id }}</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ $producto->imagen1_url }}" alt="{{ $producto->nombre }}" class="thumb-sm">
                                        @if($producto->tiene_imagenes && (count(array_filter($producto->imagen ?? [])) - 1) > 0)
                                            <span class="tag-code">+{{ count(array_filter($producto->imagen ?? [])) - 1 }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="cell-main">{{ $producto->nombre }}</span>
                                    <span class="cell-sub">{{ Str::limit($producto->descripcion, 52) }}</span>
                                </td>
                                <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                                <td>{{ $producto->tipoPrenda->nombre ?? 'N/A' }}</td>
                                <td>
                                    <span class="cell-main">{{ $producto->precio_formateado }}</span>
                                    @if($producto->descuento > 0)
                                        <span class="cell-sub">Antes ${{ number_format($producto->precio / (1 - $producto->descuento / 100), 2) }} · -{{ $producto->descuento_formateado }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status {{ $producto->existencia > 0 ? 'is-on' : 'is-off' }}">
                                        <i></i>{{ $producto->existencia }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status {{ $producto->estado ? 'is-on' : 'is-off' }}">
                                        <i></i>{{ $producto->estado_texto }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('productos.show', $producto->id) }}" class="link-action">Ver</a>
                                        <a href="{{ route('productos.edit', $producto->id) }}" class="link-action is-muted">Editar</a>
                                        @if(Auth::guard('admin')->user()->esMaster())
                                            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="link-action is-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="panel">
            <div class="empty">Todavía no hay productos registrados.</div>
        </div>
    @endif
</div>
@endsection
