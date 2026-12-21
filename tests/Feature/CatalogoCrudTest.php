<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Categoria;
use App\Models\Color;
use App\Models\TipoPrenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogoCrudTest extends TestCase
{
    use RefreshDatabase;

    private Administrador $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->crearAdministrador();
    }

    public function test_crud_completo_de_categorias(): void
    {
        $this->actingAs($this->admin, 'admin')->get('/categorias')->assertOk();
        $this->actingAs($this->admin, 'admin')->get('/categorias/create')->assertOk();

        $this->actingAs($this->admin, 'admin')
            ->post('/categorias', ['nombre' => 'Tintorería', 'estado' => '1'])
            ->assertRedirect(route('categorias.index'));

        $categoria = Categoria::where('nombre', 'Tintorería')->firstOrFail();

        $this->actingAs($this->admin, 'admin')
            ->get('/categorias/' . $categoria->id)
            ->assertOk()
            ->assertSee('Tintorería');

        $this->actingAs($this->admin, 'admin')
            ->get('/categorias/' . $categoria->id . '/edit')
            ->assertOk()
            ->assertSee('Tintorería');

        $this->actingAs($this->admin, 'admin')
            ->put('/categorias/' . $categoria->id, ['nombre' => 'Tintorería fina', 'estado' => '0'])
            ->assertRedirect(route('categorias.index'));

        $categoria->refresh();
        $this->assertSame('Tintorería fina', $categoria->nombre);
        $this->assertFalse((bool) $categoria->estado);

        $this->actingAs($this->admin, 'admin')
            ->delete('/categorias/' . $categoria->id)
            ->assertRedirect(route('categorias.index'));

        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }

    public function test_categoria_requiere_nombre(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->from('/categorias/create')
            ->post('/categorias', ['nombre' => '', 'estado' => '1'])
            ->assertRedirect('/categorias/create')
            ->assertSessionHasErrors('nombre');
    }

    public function test_crud_completo_de_colores(): void
    {
        $this->actingAs($this->admin, 'admin')->get('/colores')->assertOk();
        $this->actingAs($this->admin, 'admin')->get('/colores/create')->assertOk();

        $this->actingAs($this->admin, 'admin')
            ->post('/colores', ['nombre' => 'Rojo', 'codigo_hex' => '#FF0000', 'estado' => '1'])
            ->assertRedirect(route('colores.index'));

        $color = Color::where('nombre', 'Rojo')->firstOrFail();

        $this->actingAs($this->admin, 'admin')->get('/colores/' . $color->id)->assertOk()->assertSee('Rojo');
        $this->actingAs($this->admin, 'admin')->get('/colores/' . $color->id . '/edit')->assertOk()->assertSee('#FF0000');

        $this->actingAs($this->admin, 'admin')
            ->put('/colores/' . $color->id, ['nombre' => 'Rojo intenso', 'codigo_hex' => '#CC0000', 'estado' => '1'])
            ->assertRedirect(route('colores.index'));

        $color->refresh();
        $this->assertSame('Rojo intenso', $color->nombre);
        $this->assertSame('#CC0000', $color->codigo_hex);

        $this->actingAs($this->admin, 'admin')
            ->delete('/colores/' . $color->id)
            ->assertRedirect(route('colores.index'));

        $this->assertDatabaseMissing('colores', ['id' => $color->id]);
    }

    public function test_color_rechaza_codigo_hex_invalido(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->from('/colores/create')
            ->post('/colores', ['nombre' => 'Raro', 'codigo_hex' => 'rojo', 'estado' => '1'])
            ->assertRedirect('/colores/create')
            ->assertSessionHasErrors('codigo_hex');

        $this->assertDatabaseCount('colores', 0);
    }

    public function test_crud_completo_de_tipos_de_prenda(): void
    {
        $this->actingAs($this->admin, 'admin')->get('/tipo-prendas')->assertOk();
        $this->actingAs($this->admin, 'admin')->get('/tipo-prendas/create')->assertOk();

        $this->actingAs($this->admin, 'admin')
            ->post('/tipo-prendas', ['nombre' => 'Traje', 'estado' => '1'])
            ->assertRedirect(route('tipo-prendas.index'));

        $tipo = TipoPrenda::where('nombre', 'Traje')->firstOrFail();

        $this->actingAs($this->admin, 'admin')->get('/tipo-prendas/' . $tipo->id)->assertOk()->assertSee('Traje');
        $this->actingAs($this->admin, 'admin')->get('/tipo-prendas/' . $tipo->id . '/edit')->assertOk()->assertSee('Traje');

        $this->actingAs($this->admin, 'admin')
            ->put('/tipo-prendas/' . $tipo->id, ['nombre' => 'Traje completo', 'estado' => '1'])
            ->assertRedirect(route('tipo-prendas.index'));

        $tipo->refresh();
        $this->assertSame('Traje completo', $tipo->nombre);

        $this->actingAs($this->admin, 'admin')
            ->delete('/tipo-prendas/' . $tipo->id)
            ->assertRedirect(route('tipo-prendas.index'));

        $this->assertDatabaseMissing('tipo_prendas', ['id' => $tipo->id]);
    }
}
