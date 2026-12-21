<?php

namespace Tests\Feature;

use App\Models\Administrador;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_de_login_carga_para_invitados(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Iniciar Sesión')
            ->assertSee('Iniciar sesión con Google');
    }

    public function test_un_invitado_es_redirigido_al_login_al_intentar_entrar_al_inicio(): void
    {
        $this->get('/inicio')->assertRedirect(route('login'));
        $this->get('/clientes')->assertRedirect(route('login'));
    }

    public function test_un_administrador_activo_puede_iniciar_sesion(): void
    {
        $admin = $this->crearAdministrador([
            'usuario' => 'admin',
            'contraseña' => Hash::make('Password123'),
        ]);

        $response = $this->post('/login', [
            'usuario' => 'admin',
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/inicio');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get('/inicio')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee($admin->nombre_completo);
    }

    public function test_el_login_falla_con_password_incorrecto(): void
    {
        $admin = $this->crearAdministrador([
            'usuario' => 'admin',
            'contraseña' => Hash::make('Password123'),
        ]);

        $this->from('/')->post('/login', [
            'usuario' => 'admin',
            'password' => 'incorrecta',
        ])->assertRedirect('/')->assertSessionHasErrors('password');

        $this->assertGuest('admin');
    }

    public function test_un_administrador_inactivo_no_puede_iniciar_sesion(): void
    {
        $this->crearAdministrador([
            'usuario' => 'inactivo',
            'contraseña' => Hash::make('Password123'),
            'estado' => 0,
        ]);

        $this->from('/')->post('/login', [
            'usuario' => 'inactivo',
            'password' => 'Password123',
        ])->assertRedirect('/')->assertSessionHasErrors('estado');

        $this->assertGuest('admin');
    }

    public function test_un_administrador_autenticado_es_redirigido_del_login_al_inicio(): void
    {
        $admin = $this->crearAdministrador();

        $this->actingAs($admin, 'admin')
            ->get('/')
            ->assertRedirect(route('inicio'));
    }

    public function test_un_administrador_puede_cerrar_sesion(): void
    {
        $admin = $this->crearAdministrador();

        $this->actingAs($admin, 'admin')
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest('admin');
    }

    public function test_las_rutas_del_crud_requieren_autenticacion(): void
    {
        $this->get('/administradores')->assertRedirect(route('login'));
        $this->get('/productos')->assertRedirect(route('login'));
        $this->get('/categorias')->assertRedirect(route('login'));
        $this->get('/colores')->assertRedirect(route('login'));
        $this->get('/tipo-prendas')->assertRedirect(route('login'));
    }
}
