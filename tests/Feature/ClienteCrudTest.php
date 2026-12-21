<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClienteCrudTest extends TestCase
{
    use RefreshDatabase;

    private Administrador $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = $this->crearAdministrador();
    }

    public function test_admin_puede_ver_el_listado_y_formulario_de_clientes(): void
    {
        $cliente = Cliente::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'correo' => 'ana@example.test',
            'telefono' => '3312345678',
            'direccion' => 'Calle 1',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->get('/clientes')
            ->assertOk()
            ->assertSee('Ana Pérez');

        $this->actingAs($this->admin, 'admin')
            ->get('/clientes/create')
            ->assertOk();

        $this->actingAs($this->admin, 'admin')
            ->get('/clientes/' . $cliente->id)
            ->assertOk()
            ->assertSee('ana@example.test');
    }

    public function test_admin_puede_crear_un_cliente_con_imagen(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post('/clientes', [
                'nombres' => 'Luis',
                'apellidos' => 'Gómez',
                'correo' => 'luis@example.test',
                'telefono' => '3327851419',
                'direccion' => 'Av. Siempre Viva 742',
                'imagen' => $this->imagenFake('cliente.png'),
            ])
            ->assertRedirect(route('clientes.index'));

        $cliente = Cliente::where('correo', 'luis@example.test')->firstOrFail();
        $this->assertSame('Luis Gómez', $cliente->nombre_completo);
        $this->assertNotNull($cliente->avatar);
        Storage::disk('public')->assertExists($cliente->avatar);
    }

    public function test_crear_cliente_requiere_imagen_y_correo_unico(): void
    {
        Cliente::create([
            'nombres' => 'Existente',
            'apellidos' => 'Uno',
            'correo' => 'repetido@example.test',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->from('/clientes/create')
            ->post('/clientes', [
                'nombres' => 'Luis',
                'apellidos' => 'Gómez',
                'correo' => 'repetido@example.test',
            ])
            ->assertRedirect('/clientes/create')
            ->assertSessionHasErrors(['correo', 'imagen']);
    }

    public function test_admin_puede_actualizar_un_cliente_manteniendo_su_imagen(): void
    {
        Storage::disk('public')->put('clientes/actual.png', 'contenido');
        $cliente = Cliente::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'correo' => 'ana@example.test',
            'avatar' => 'clientes/actual.png',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->put('/clientes/' . $cliente->id, [
                'nombres' => 'Ana María',
                'apellidos' => 'Pérez',
                'correo' => 'ana@example.test',
                'telefono' => '3300000000',
                'direccion' => 'Nueva dirección',
            ])
            ->assertRedirect(route('clientes.index'));

        $cliente->refresh();
        $this->assertSame('Ana María', $cliente->nombres);
        $this->assertSame('clientes/actual.png', $cliente->avatar);
        Storage::disk('public')->assertExists('clientes/actual.png');
    }

    public function test_admin_puede_cambiar_imagen_y_eliminar_un_cliente(): void
    {
        Storage::disk('public')->put('clientes/vieja.png', 'contenido');
        $cliente = Cliente::create([
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'correo' => 'ana@example.test',
            'avatar' => 'clientes/vieja.png',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->put('/clientes/' . $cliente->id, [
                'nombres' => 'Ana',
                'apellidos' => 'Pérez',
                'correo' => 'ana@example.test',
                'imagen' => $this->imagenFake('nueva.png'),
            ])
            ->assertRedirect(route('clientes.index'));

        $cliente->refresh();
        $this->assertNotSame('clientes/vieja.png', $cliente->avatar);
        Storage::disk('public')->assertMissing('clientes/vieja.png');
        Storage::disk('public')->assertExists($cliente->avatar);

        $avatar = $cliente->avatar;

        $this->actingAs($this->admin, 'admin')
            ->delete('/clientes/' . $cliente->id)
            ->assertRedirect(route('clientes.index'));

        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
        Storage::disk('public')->assertMissing($avatar);
    }
}
