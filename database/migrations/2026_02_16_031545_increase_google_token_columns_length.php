<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $driver = Schema::getConnection()->getDriverName();

        // En MySQL/MariaDB los VARCHAR(255) se quedan cortos para los tokens de Google.
        // En SQLite/PostgreSQL el tipo TEXT ya se comporta como texto sin límite práctico.
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE administradores MODIFY google_token TEXT NULL');
            DB::statement('ALTER TABLE administradores MODIFY google_refresh_token TEXT NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE administradores ALTER COLUMN google_token TYPE TEXT');
            DB::statement('ALTER TABLE administradores ALTER COLUMN google_refresh_token TYPE TEXT');
        }
    }

    public function down()
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE administradores MODIFY google_token VARCHAR(255) NULL');
            DB::statement('ALTER TABLE administradores MODIFY google_refresh_token VARCHAR(255) NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE administradores ALTER COLUMN google_token TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE administradores ALTER COLUMN google_refresh_token TYPE VARCHAR(255)');
        }
    }
};
