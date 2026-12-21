@extends('layouts.app')
@section('titulo', 'Administradores')

@section('contenido')
<div class="admin-main">
    <div class="page-head">
        <div>
            <span class="eyebrow">Equipo</span>
            <h1>Administradores</h1>
            <p>Cuentas con acceso al panel. Solo un administrador MASTER puede eliminar cuentas.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('administradores.create') }}" class="btn btn-gold">Nuevo administrador</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="panel">
        @if($administradores->count() > 0)
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Administrador</th>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($administradores as $admin)
                            <tr>
                                <td class="tag-code">#{{ $admin->id }}</td>
                                <td><img src="{{ $admin->avatar_url }}" alt="{{ $admin->nombre_completo }}" class="thumb-sm"></td>
                                <td><span class="cell-main">{{ $admin->nombre_completo }}</span></td>
                                <td><span class="tag-code">{{ $admin->usuario }}</span></td>
                                <td>{{ $admin->correo }}</td>
                                <td><span class="tag">{{ $admin->rol }}</span></td>
                                <td>
                                    <span class="status {{ $admin->estado ? 'is-on' : 'is-off' }}">
                                        <i></i>{{ $admin->estado_texto }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('administradores.show', $admin->id) }}" class="link-action">Ver</a>
                                        <a href="{{ route('administradores.edit', $admin->id) }}" class="link-action is-muted">Editar</a>
                                        @if(Auth::guard('admin')->user()->esMaster())
                                            <form action="{{ route('administradores.destroy', $admin->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="link-action is-danger" onclick="return confirm('¿Eliminar esta cuenta de administrador?')">Eliminar</button>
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
            <div class="empty">Todavía no hay administradores registrados.</div>
        @endif
    </div>
</div>
@endsection
