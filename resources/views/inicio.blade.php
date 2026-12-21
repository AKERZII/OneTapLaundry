@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<div class="admin-main">
    <div class="dash-head">
        <div>
            <span class="eyebrow">Resumen</span>
            <h1>
                @if(isset($adminAutenticado))
                    Hola, {{ $adminAutenticado->nombre_completo }}
                    @if($adminAutenticado->esMaster())
                        <span class="role-badge">MASTER</span>
                    @else
                        <span class="role-badge">BASE</span>
                    @endif
                @else
                    Panel de OneTapLaundry
                @endif
            </h1>
            <p>Así va la operación hoy · {{ now()->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('productos.create') }}" class="btn btn-gold">Nuevo producto</a>
    </div>

    @if(session('success'))
        <div class="skin-alert skin-alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="skin-alert skin-alert-error">{{ session('error') }}</div>
    @endif

    <div class="kpi-grid">
        <a href="{{ route('clientes.index') }}" class="kpi">
            <span class="kpi-label">Clientes</span>
            <span class="kpi-num">{{ $totalClientes ?? 0 }}</span>
            <span class="kpi-link">Ver clientes →</span>
        </a>
        <a href="{{ route('productos.index') }}" class="kpi">
            <span class="kpi-label">Productos</span>
            <span class="kpi-num">{{ $totalProductos ?? 0 }}</span>
            <span class="kpi-link">Ver productos →</span>
        </a>
        <a href="{{ route('categorias.index') }}" class="kpi">
            <span class="kpi-label">Categorías</span>
            <span class="kpi-num">{{ $totalCategorias ?? 0 }}</span>
            <span class="kpi-link">Ver categorías →</span>
        </a>
        <a href="{{ route('administradores.index') }}" class="kpi">
            <span class="kpi-label">Administradores</span>
            <span class="kpi-num">{{ $totalAdministradores ?? 0 }}</span>
            <span class="kpi-link">Ver cuentas →</span>
        </a>
    </div>

    <div class="dash-grid">
        <section class="panel">
            <div class="panel-head">
                <h2>Clientes recientes</h2>
                <a href="{{ route('clientes.create') }}" class="btn btn-line" style="padding: 7px 12px; font-size: 13px;">Nuevo cliente</a>
            </div>
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientesRecientes ?? [] as $cliente)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="avatar-dot">{{ substr($cliente->nombre_completo, 0, 1) }}</span>
                                        <div>
                                            <span class="cell-main">{{ $cliente->nombre_completo }}</span>
                                            <span class="cell-sub">#{{ $cliente->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $cliente->correo ?? 'No especificado' }}</td>
                                <td>{{ $cliente->telefono ?? 'No especificado' }}</td>
                                <td>
                                    <div class="mini-actions">
                                        <a href="{{ route('clientes.show', $cliente->id) }}">Ver</a>
                                        <a href="{{ route('clientes.edit', $cliente->id) }}">Editar</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">Todavía no hay clientes registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Productos recientes</h2>
                <a href="{{ route('productos.index') }}" class="btn btn-line" style="padding: 7px 12px; font-size: 13px;">Ver todos</a>
            </div>
            <div class="panel-body">
                @forelse($productosRecientes ?? [] as $producto)
                    <div class="prod-mini">
                        @if($producto->tiene_imagenes)
                            <img src="{{ $producto->imagen1_url }}" alt="{{ $producto->nombre }}" class="prod-mini-img">
                        @endif
                        <div>
                            <h3>{{ $producto->nombre }}</h3>
                            <div class="price">${{ number_format($producto->precio, 2) }}</div>
                            <p>{{ Str::limit($producto->descripcion, 84) }}</p>
                            <a href="{{ route('productos.edit', $producto->id) }}" class="edit">Editar producto →</a>
                        </div>
                    </div>
                @empty
                    <div class="empty">Aún no hay productos cargados.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
