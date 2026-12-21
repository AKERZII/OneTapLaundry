<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('clientes', function (Blueprint $table) {
            // Verificar si la columna NO existe antes de agregarla
            if (!Schema::hasColumn('clientes', 'avatar')) {
                $table->string('avatar')->nullable()->after('telefono');
            }
        });
    }

    public function down()
    {
        Schema::table('clientes', function (Blueprint $table) {
            // Verificar si la columna existe antes de eliminarla
            if (Schema::hasColumn('clientes', 'avatar')) {
                $table->dropColumn('avatar');
            }
        });
    }
};