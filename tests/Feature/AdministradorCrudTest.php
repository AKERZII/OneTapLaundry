<?php

namespace Tests\Feature;

use App\Models\Administrador;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdministradorCrudTest extends TestCase
{
    use RefreshDatabase;

    private Administrador $master;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->master = $this->crearAdministrador([
            'nombres' => 'Master',
            'apellidos' => 'Principal',
            'usuario' => 'master',
            'correo' => 'master@example.test',
            'rol' => 'Admin Principal',
        ]);
    }

    public function test_master_puede_ver_el_listado_de_administradores(): void
    {
        $this->actingAs($this->master, 'admin')
            ->get('/administradores')
            ->assertOk()
            ->assertSee('Administradores')
            ->assertSee('master@example.test');
    }

    public function test_master_puede_crear_un_administrador_con_imagen(): void
    {
        $response = $this->actingAs($this->master, 'admin')
            ->post('/administradores', [
                'nombres' => 'Nuevo',
                'apellidos' => 'Admin',
                'correo' => 'nuevo@example.test',
                'usuario' => 'nuevo',
                'contraseña' => 'Secreta123',
                'confirmar_contraseña' => 'Secreta123',
                'rol' => 'Administrador',
                'estado' => '1',
                'imagen' => $this->imagenFake('admin.png'),
            ]);

        $response->assertRedirect(route('administradores.index'));

        $nuevo = Administrador::where('usuario', 'nuevo')->firstOrFail();
        $this->assertSame('nuevo@example.test', $nuevo->correo);
        $this->assertTrue(Hash::check('Secreta123', $nuevo->contraseña));
        $this->assertNotNull($nuevo->avatar);
        Storage::disk('public')->assertExists($nuevo->avatar);
    }

    public function test_crear_administrador_valida_confirmacion_de_contrasena(): void
    {
        $this->actingAs($this->master, 'admin')
            ->from('/administradores/create')
            ->post('/administradores', [
                'nombres' => 'Nuevo',
                'apellidos' => 'Admin',
                'correo' => 'nuevo@example.test',
                'usuario' => 'nuevo',
                'contraseña' => 'Secreta123',
                'confirmar_contraseña' => 'OtraCosa123',
                'rol' => 'Administrador',
                'estado' => '1',
                'imagen' => $this->imagenFake(),
            ])
            ->assertRedirect('/administradores/create')
            ->assertSessionHasErrors('confirmar_contraseña');

        $this->assertDatabaseMissing('administradores', ['usuario' => 'nuevo']);
    }

    public function test_master_puede_actualizar_un_administrador_sin_cambiar_contrasena(): void
    {
        $admin = $this->crearAdministrador([
            'usuario' => 'base',
            'correo' => 'base@example.test',
            'rol' => 'Administrador',
        ]);
        $hashOriginal = $admin->contraseña;

        $this->actingAs($this->master, 'admin')
            ->put('/administradores/' . $admin->id, [
                'nombres' => 'Editado',
                'apellidos' => 'Apellido',
                'correo' => 'base@example.test',
                'usuario' => 'base',
                'contraseña' => '',
                'confirmar_contraseña' => '',
                'rol' => 'Administrador',
                'estado' => '1',
            ])
            ->assertRedirect(route('administradores.index'));

        $admin->refresh();
        $this->assertSame('Editado', $admin->nombres);
        $this->assertSame($hashOriginal, $admin->contraseña);
    }

    public function test_master_puede_cambiar_la_contrasena_y_la_imagen(): void
    {
        $admin = $this->crearAdministrador([
            'usuario' => 'base',
            'correo' => 'base@example.test',
            'avatar' => 'administradores/anterior.png',
        ]);
        Storage::disk('public')->put('administradores/anterior.png', 'contenido');

        $this->actingAs($this->master, 'admin')
            ->put('/administradores/' . $admin->id, [
                'nombres' => 'Base',
                'apellidos' => 'Actualizado',
                'correo' => 'base@example.test',
                'usuario' => 'base',
                'contraseña' => 'NuevaClave123',
                'confirmar_contraseña' => 'NuevaClave123',
                'rol' => 'Administrador',
                'estado' => '1',
                'imagen' => $this->imagenFake('nueva.png'),
            ])
            ->assertRedirect(route('administradores.index'));

        $admin->refresh();
        $this->assertTrue(Hash::check('NuevaClave123', $admin->contraseña));
        Storage::disk('public')->assertMissing('administradores/anterior.png');
        Storage::disk('public')->assertExists($admin->avatar);
    }

    public function test_master_puede_eliminar_a_otro_administrador(): void
    {
        $admin = $this->crearAdministrador([
            'usuario' => 'eliminar',
            'correo' => 'eliminar@example.test',
            'avatar' => 'administradores/borrar.png',
        ]);
        Storage::disk('public')->put('administradores/borrar.png', 'contenido');

        $this->actingAs($this->master, 'admin')
            ->delete('/administradores/' . $admin->id)
            ->assertRedirect(route('administradores.index'));

        $this->assertDatabaseMissing('administradores', ['id' => $admin->id]);
        Storage::disk('public')->assertMissing('administradores/borrar.png');
    }

    public function test_un_administrador_base_no_puede_eliminar_administradores(): void
    {
        $base = $this->crearAdministrador([
            'usuario' => 'base',
            'correo' => 'base@example.test',
            'rol' => 'Administrador',
        ]);
        $otro = $this->crearAdministrador([
            'usuario' => 'otro',
            'correo' => 'otro@example.test',
            'rol' => 'Administrador',
        ]);

        $this->actingAs($base, 'admin')
            ->delete('/administradores/' . $otro->id)
            ->assertForbidden();

        $this->assertDatabaseHas('administradores', ['id' => $otro->id]);
    }

    public function test_master_no_puede_eliminar_su_propia_cuenta(): void
    {
        $this->actingAs($this->master, 'admin')
            ->delete('/administradores/' . $this->master->id)
            ->assertRedirect(route('administradores.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('administradores', ['id' => $this->master->id]);
    }

    public function test_se_pueden_ver_los_detalles_y_el_formulario_de_edicion(): void
    {
        $admin = $this->crearAdministrador(['correo' => 'detalle@example.test']);

        $this->actingAs($this->master, 'admin')
            ->get('/administradores/' . $admin->id)
            ->assertOk()
            ->assertSee($admin->correo);

        $this->actingAs($this->master, 'admin')
            ->get('/administradores/' . $admin->id . '/edit')
            ->assertOk()
            ->assertSee($admin->usuario);
    }
}
