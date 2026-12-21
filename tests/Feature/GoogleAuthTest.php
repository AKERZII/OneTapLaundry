<?php

namespace Tests\Feature;

use App\Models\Administrador;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function simularUsuarioGoogle(string $id, string $email): void
    {
        $googleUser = (new SocialiteUser)->map([
            'id' => $id,
            'name' => 'Usuario Google',
            'email' => $email,
            'avatar' => 'https://example.test/avatar.png',
        ]);
        $googleUser->token = 'google-token-de-prueba';
        $googleUser->refreshToken = 'google-refresh-token-de-prueba';

        $driver = \Mockery::mock();
        $driver->shouldReceive('stateless')->andReturnSelf();
        $driver->shouldReceive('user')->andReturn($googleUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($driver);
    }

    public function test_un_administrador_registrado_puede_entrar_con_google(): void
    {
        $admin = $this->crearAdministrador([
            'correo' => 'admin@example.test',
            'avatar' => null,
            'google_id' => null,
        ]);

        $this->simularUsuarioGoogle('google-123', 'admin@example.test');

        $this->get('/auth/google/callback')->assertRedirect('/inicio');

        $this->assertAuthenticatedAs($admin, 'admin');

        $admin->refresh();
        $this->assertSame('google-123', $admin->google_id);
        $this->assertSame('google-token-de-prueba', $admin->google_token);
        $this->assertSame('google-refresh-token-de-prueba', $admin->google_refresh_token);
        $this->assertSame('https://example.test/avatar.png', $admin->avatar);
    }

    public function test_un_correo_no_registrado_no_puede_entrar_con_google(): void
    {
        $this->simularUsuarioGoogle('google-999', 'desconocido@example.test');

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('error');

        $this->assertGuest('admin');
    }

    public function test_un_administrador_inactivo_no_puede_entrar_con_google(): void
    {
        $this->crearAdministrador([
            'correo' => 'inactivo@example.test',
            'estado' => 0,
        ]);

        $this->simularUsuarioGoogle('google-456', 'inactivo@example.test');

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('error');

        $this->assertGuest('admin');
    }

    public function test_una_cuenta_de_google_no_puede_vincularse_a_dos_administradores(): void
    {
        Administrador::create([
            'nombres' => 'Otro',
            'apellidos' => 'Admin',
            'correo' => 'otro@example.test',
            'usuario' => 'otro',
            'contraseña' => Hash::make('Password123'),
            'rol' => 'Administrador',
            'estado' => 1,
            'google_id' => 'google-compartido',
        ]);

        $this->crearAdministrador(['correo' => 'admin@example.test']);

        $this->simularUsuarioGoogle('google-compartido', 'admin@example.test');

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('error');

        $this->assertGuest('admin');
    }

    public function test_un_administrador_puede_desvincular_su_cuenta_de_google(): void
    {
        $admin = $this->crearAdministrador([
            'google_id' => 'google-123',
            'google_token' => 'token',
            'google_refresh_token' => 'refresh',
        ]);

        $this->actingAs($admin, 'admin')
            ->delete('/auth/google/unlink')
            ->assertRedirect();

        $admin->refresh();
        $this->assertNull($admin->google_id);
        $this->assertNull($admin->google_token);
        $this->assertNull($admin->google_refresh_token);
    }
}
