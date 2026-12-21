<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea las tablas base del sistema. Se usan guardas hasTable()
     * para poder ejecutar la migración también sobre bases existentes.
     */
    public function up(): void
    {
        if (!Schema::hasTable('categorias')) {
            Schema::create('categorias', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->boolean('estado')->default(true);
            });
        }

        if (!Schema::hasTable('tipo_prendas')) {
            Schema::create('tipo_prendas', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->boolean('estado')->default(true);
            });
        }

        if (!Schema::hasTable('tipos_servicio')) {
            Schema::create('tipos_servicio', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->boolean('estado')->default(true);
            });
        }

        if (!Schema::hasTable('colores')) {
            Schema::create('colores', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->string('codigo_hex', 7)->nullable();
                $table->boolean('estado')->default(true);
            });
        }

        if (!Schema::hasTable('administradores')) {
            Schema::create('administradores', function (Blueprint $table) {
                $table->id();
                $table->string('nombres', 100);
                $table->string('apellidos', 100);
                $table->string('correo', 150)->unique();
                $table->string('usuario', 50)->unique();
                $table->string('contraseña');
                $table->string('rol', 50)->default('Administrador');
                $table->boolean('estado')->default(true);
            });
        }

        if (!Schema::hasTable('clientes')) {
            Schema::create('clientes', function (Blueprint $table) {
                $table->id();
                $table->string('nombres', 100);
                $table->string('apellidos', 100);
                $table->string('correo', 150)->unique();
                $table->string('direccion')->nullable();
                $table->string('telefono', 20)->nullable();
            });
        }

        if (!Schema::hasTable('productos')) {
            Schema::create('productos', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 200);
                $table->text('descripcion')->nullable();
                $table->unsignedBigInteger('categoria_id')->index();
                $table->unsignedBigInteger('tipo_prenda_id')->index();
                $table->unsignedBigInteger('tipo_servicio_id')->nullable()->index();
                $table->decimal('precio', 10, 2)->default(0);
                $table->integer('existencia')->default(0);
                $table->decimal('descuento', 5, 2)->nullable()->default(0);
                $table->boolean('estado')->default(true);
            });
        }

        if (!Schema::hasTable('pedidos')) {
            Schema::create('pedidos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cliente_id')->index();
                $table->date('fecha')->nullable();
                $table->decimal('iva', 10, 2)->nullable()->default(0);
                $table->decimal('descuento', 10, 2)->nullable()->default(0);
                $table->decimal('total', 10, 2)->nullable()->default(0);
                $table->string('estado', 30)->default('pendiente');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('clientes');
        Schema::dropIfExists('administradores');
        Schema::dropIfExists('colores');
        Schema::dropIfExists('tipos_servicio');
        Schema::dropIfExists('tipo_prendas');
        Schema::dropIfExists('categorias');
    }
};
