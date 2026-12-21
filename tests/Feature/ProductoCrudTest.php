<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\TipoPrenda;
use App\Models\TipoServicio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductoCrudTest extends TestCase
{
    use RefreshDatabase;

    private Administrador $admin;
    private Categoria $categoria;
    private TipoPrenda $tipoPrenda;
    private TipoServicio $tipoServicio;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = $this->crearAdministrador();
        $this->categoria = Categoria::create(['nombre' => 'Lavado', 'estado' => 1]);
        $this->tipoPrenda = TipoPrenda::create(['nombre' => 'Camisa', 'estado' => 1]);
        $this->tipoServicio = TipoServicio::create(['nombre' => 'Lavado en seco', 'estado' => 1]);
    }

    private function datosProducto(array $overrides = []): array
    {
        return array_merge([
            'nombre' => 'Lavado de camisa',
            'descripcion' => 'Servicio de lavado profesional',
            'precio' => '45.50',
            'categoria_id' => $this->categoria->id,
            'tipo_prenda_id' => $this->tipoPrenda->id,
            'tipo_servicio_id' => $this->tipoServicio->id,
            'existencia' => '10',
            'descuento' => '5',
            'estado' => '1',
        ], $overrides);
    }

    public function test_admin_puede_ver_el_formulario_de_nuevo_producto(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->get('/productos/create')
            ->assertOk()
            ->assertSee('Lavado')
            ->assertSee('Camisa')
            ->assertSee('Lavado en seco');
    }

    public function test_admin_puede_crear_un_producto_con_tres_imagenes(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post('/productos', $this->datosProducto([
                'imagenes' => [
                    $this->imagenFake('p1.png'),
                    $this->imagenFake('p2.png'),
                    $this->imagenFake('p3.png'),
                ],
            ]))
            ->assertRedirect(route('productos.index'));

        $producto = Producto::where('nombre', 'Lavado de camisa')->firstOrFail();
        $this->assertCount(3, $producto->imagen);
        $this->assertTrue($producto->tiene_imagenes);
        $this->assertSame($this->categoria->id, $producto->categoria->id);
        $this->assertSame($this->tipoPrenda->id, $producto->tipoPrenda->id);
        $this->assertSame($this->tipoServicio->id, $producto->tipoServicio->id);

        foreach ($producto->imagen as $ruta) {
            Storage::disk('public')->assertExists($ruta);
        }

        $this->actingAs($this->admin, 'admin')
            ->get('/productos')
            ->assertOk()
            ->assertSee('Lavado de camisa');

        $this->actingAs($this->admin, 'admin')
            ->get('/productos/' . $producto->id)
            ->assertOk()
            ->assertSee('Lavado de camisa');

        $this->actingAs($this->admin, 'admin')
            ->get('/productos/' . $producto->id . '/edit')
            ->assertOk()
            ->assertSee('Lavado de camisa');
    }

    public function test_crear_producto_exige_tres_imagenes(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->from('/productos/create')
            ->post('/productos', $this->datosProducto([
                'imagenes' => [$this->imagenFake('p1.png')],
            ]))
            ->assertRedirect('/productos/create')
            ->assertSessionHasErrors('imagenes');

        $this->assertDatabaseCount('productos', 0);
    }

    public function test_admin_puede_reemplazar_imagenes_y_eliminar_un_producto(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post('/productos', $this->datosProducto([
                'imagenes' => [
                    $this->imagenFake('p1.png'),
                    $this->imagenFake('p2.png'),
                    $this->imagenFake('p3.png'),
                ],
            ]));

        $producto = Producto::firstOrFail();
        $antiguas = $producto->imagen;

        $this->actingAs($this->admin, 'admin')
            ->put('/productos/' . $producto->id, $this->datosProducto([
                'nombre' => 'Lavado premium',
                'reemplazar_imagenes' => '1',
                'imagenes' => [
                    $this->imagenFake('n1.png'),
                    $this->imagenFake('n2.png'),
                ],
            ]))
            ->assertRedirect(route('productos.index'));

        $producto->refresh();
        $this->assertSame('Lavado premium', $producto->nombre);
        $this->assertCount(2, $producto->imagen);

        foreach ($antiguas as $ruta) {
            Storage::disk('public')->assertMissing($ruta);
        }

        $nuevas = $producto->imagen;
        foreach ($nuevas as $ruta) {
            Storage::disk('public')->assertExists($ruta);
        }

        $this->actingAs($this->admin, 'admin')
            ->delete('/productos/' . $producto->id)
            ->assertRedirect(route('productos.index'));

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
        foreach ($nuevas as $ruta) {
            Storage::disk('public')->assertMissing($ruta);
        }
    }

    public function test_actualizar_producto_sin_imagen_conserva_las_existentes(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post('/productos', $this->datosProducto([
                'imagenes' => [
                    $this->imagenFake('p1.png'),
                    $this->imagenFake('p2.png'),
                    $this->imagenFake('p3.png'),
                ],
            ]));

        $producto = Producto::firstOrFail();
        $imagenes = $producto->imagen;

        $this->actingAs($this->admin, 'admin')
            ->put('/productos/' . $producto->id, $this->datosProducto(['precio' => '60']))
            ->assertRedirect(route('productos.index'));

        $producto->refresh();
        $this->assertSame($imagenes, $producto->imagen);
        $this->assertEquals(60.0, $producto->precio);
    }
}
