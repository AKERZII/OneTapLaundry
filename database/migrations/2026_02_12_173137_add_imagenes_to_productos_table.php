<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Verificar si la columna NO existe antes de crearla
        if (!Schema::hasColumn('productos', 'imagen')) {
            Schema::table('productos', function (Blueprint $table) {
                $table->json('imagen')->nullable()->after('estado');
            });
        }
    }

    public function down()
    {
        Schema::table('productos', function (Blueprint $table) {
            if (Schema::hasColumn('productos', 'imagen')) {
                $table->dropColumn('imagen');
            }
        });
    }
};