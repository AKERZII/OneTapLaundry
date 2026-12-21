<?php

namespace Tests;

use App\Models\Administrador;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Los tests no dependen de que los assets de Vite estén compilados.
        $this->withoutVite();
    }

    /**
     * Crea un administrador para pruebas.
     */
    protected function crearAdministrador(array $overrides = []): Administrador
    {
        $datos = array_merge([
            'nombres' => 'Admin',
            'apellidos' => 'Prueba',
            'correo' => 'admin' . uniqid() . '@example.test',
            'usuario' => 'admin' . uniqid(),
            'contraseña' => Hash::make('Password123'),
            'rol' => 'Admin Principal',
            'estado' => 1,
        ], $overrides);

        return Administrador::create($datos);
    }

    /**
     * PNG 1x1 válido para probar subidas de imagen sin requerir la extensión GD.
     */
    protected function imagenFake(string $nombre = 'foto.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($nombre, $png);
    }
}
