<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('administradores', function (Blueprint $table) {
            if (!Schema::hasColumn('administradores', 'remember_token')) {
                $table->rememberToken()->nullable()->after('google_refresh_token');
            }
        });
    }

    public function down()
    {
        Schema::table('administradores', function (Blueprint $table) {
            if (Schema::hasColumn('administradores', 'remember_token')) {
                $table->dropColumn('remember_token');
            }
        });
    }
};