@extends('layouts.app')
@section('titulo', 'Clientes')

@section('contenido')
<div class="admin-main">
    <div class="page-head">
        <div>
            <span class="eyebrow">Gestión de clientes</span>
            <h1>Clientes</h1>
            <p>Listado de clientes registrados en el sistema.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('clientes.create') }}" class="btn btn-gold">Nuevo cliente</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="panel">
        @if($clientes->count() > 0)
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Nombre completo</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clientes as $cliente)
                            <tr>
                                <td class="tag-code">#{{ $cliente->id }}</td>
                                <td><img src="{{ $cliente->avatar_url }}" alt="{{ $cliente->nombre_completo }}" class="thumb-sm"></td>
                                <td><span class="cell-main">{{ $cliente->nombre_completo }}</span></td>
                                <td>{{ $cliente->correo }}</td>
                                <td>{{ $cliente->telefono ?: '—' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('clientes.show', $cliente->id) }}" class="link-action">Ver</a>
                                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="link-action is-muted">Editar</a>
                                        @if(Auth::guard('admin')->user()->esMaster())
                                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="link-action is-danger" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">Todavía no hay clientes registrados.</div>
        @endif
    </div>
</div>
@endsection
