<?php

namespace Database\Seeders;

use App\Models\Administrador;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Color;
use App\Models\Producto;
use App\Models\TipoPrenda;
use App\Models\TipoServicio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos de demostración para probar el sistema desde el primer arranque.
     */
    public function run(): void
    {
        // Administrador MASTER de acceso (cambiar credenciales en producción)
        Administrador::firstOrCreate(
            ['usuario' => env('SEED_ADMIN_USUARIO', 'admin')],
            [
                'nombres' => 'Administrador',
                'apellidos' => 'Principal',
                'correo' => env('SEED_ADMIN_EMAIL', 'admin@onetap.local'),
                'contraseña' => Hash::make(env('SEED_ADMIN_PASSWORD') ?: 'password'),
                'rol' => 'Admin Principal',
                'estado' => 1,
            ]
        );

        // Catálogos base
        $categorias = [
            'Lavado',
            'Tintorería',
            'Planchado',
            'Especiales',
        ];

        foreach ($categorias as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre], ['estado' => 1]);
        }

        $tipoPrendas = [
            'Camisa',
            'Pantalón',
            'Vestido',
            'Chaqueta',
            'Traje',
            'Ropa de cama',
        ];

        foreach ($tipoPrendas as $nombre) {
            TipoPrenda::firstOrCreate(['nombre' => $nombre], ['estado' => 1]);
        }

        $tipoServicios = [
            'Lavado en seco',
            'Lavado al agua',
            'Planchado',
            'Tintorería',
            'Tratamiento de manchas',
        ];

        foreach ($tipoServicios as $nombre) {
            TipoServicio::firstOrCreate(['nombre' => $nombre], ['estado' => 1]);
        }

        $colores = [
            'Blanco' => '#FFFFFF',
            'Negro' => '#000000',
            'Azul marino' => '#1E3A8A',
            'Rojo' => '#DC2626',
            'Verde' => '#16A34A',
        ];

        foreach ($colores as $nombre => $hex) {
            Color::firstOrCreate(['nombre' => $nombre], ['codigo_hex' => $hex, 'estado' => 1]);
        }

        // Clientes de ejemplo
        Cliente::firstOrCreate(
            ['correo' => 'cliente.demo@onetap.local'],
            [
                'nombres' => 'María',
                'apellidos' => 'García López',
                'telefono' => '3327851419',
                'direccion' => 'Av. Principal 123, Col. Centro',
            ]
        );

        Cliente::firstOrCreate(
            ['correo' => 'carlos.demo@onetap.local'],
            [
                'nombres' => 'Carlos',
                'apellidos' => 'Ramírez Soto',
                'telefono' => '3312345678',
                'direccion' => 'Calle Reforma 456, Col. Moderna',
            ]
        );

        // Productos/servicios de ejemplo (las imágenes se pueden subir desde la edición)
        $categoriaLavado = Categoria::where('nombre', 'Lavado')->first();
        $categoriaPlanchado = Categoria::where('nombre', 'Planchado')->first();
        $camisa = TipoPrenda::where('nombre', 'Camisa')->first();
        $traje = TipoPrenda::where('nombre', 'Traje')->first();
        $lavadoEnSeco = TipoServicio::where('nombre', 'Lavado en seco')->first();
        $planchado = TipoServicio::where('nombre', 'Planchado')->first();

        if ($categoriaLavado && $camisa && $lavadoEnSeco) {
            Producto::firstOrCreate(
                ['nombre' => 'Lavado de camisa'],
                [
                    'descripcion' => 'Lavado profesional y cuidado de telas para camisas.',
                    'categoria_id' => $categoriaLavado->id,
                    'tipo_prenda_id' => $camisa->id,
                    'tipo_servicio_id' => $lavadoEnSeco->id,
                    'precio' => 45.00,
                    'existencia' => 100,
                    'descuento' => 0,
                    'estado' => 1,
                ]
            );
        }

        if ($categoriaPlanchado && $traje && $planchado) {
            Producto::firstOrCreate(
                ['nombre' => 'Planchado de traje'],
                [
                    'descripcion' => 'Planchado y acabado profesional para trajes completos.',
                    'categoria_id' => $categoriaPlanchado->id,
                    'tipo_prenda_id' => $traje->id,
                    'tipo_servicio_id' => $planchado->id,
                    'precio' => 120.00,
                    'existencia' => 50,
                    'descuento' => 10,
                    'estado' => 1,
                ]
            );
        }
    }
}
