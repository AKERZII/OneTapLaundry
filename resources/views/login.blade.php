@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@php $hideNavbar = true; @endphp

@section('contenido')
<div class="auth-shell">
    <aside class="auth-aside">
        <div>
            <span class="eyebrow">Panel de gestión</span>
            <h2>La operación diaria de tu tintorería, en orden.</h2>
            <p>Clientes, productos, categorías y cuentas de administrador desde un solo lugar.</p>
        </div>
        <span class="auth-aside-foot">OneTapLaundry · Panel interno</span>
    </aside>

    <div class="auth-main">
        <div class="auth-card">
            <span class="eyebrow">Iniciar sesión</span>
            <h1>Entra al panel</h1>
            <p>Usa tu usuario y contraseña de administrador.</p>

            @if($errors->any())
                <div class="skin-alert skin-alert-error" style="margin-top: 20px;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if(session('success'))
                <div class="skin-alert skin-alert-success" style="margin-top: 20px;">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" style="margin-top: 24px;">
                @csrf

                <div class="field">
                    <label class="label" for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" required autofocus class="input" placeholder="admin" autocomplete="username">
                </div>

                <div class="field">
                    <label class="label" for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required class="input" autocomplete="current-password">
                </div>

                <label class="check" style="margin-bottom: 20px;">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Recordarme en este equipo
                </label>

                <button type="submit" class="btn btn-ink btn-lg btn-block">Ingresar</button>
            </form>

            <div class="divider">o continúa con</div>

            <a href="{{ route('auth.google.redirect') }}" class="btn btn-line btn-block">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Iniciar sesión con Google
            </a>

            <p style="margin-top: 14px; font-size: 12.5px; color: var(--muted); text-align: center;">
                Solo pueden entrar con Google los administradores ya registrados.
            </p>
        </div>
    </div>
</div>
@endsection
