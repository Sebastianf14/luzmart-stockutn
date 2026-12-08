<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            if (!Schema::hasColumn('proveedores', 'celular')) {
                $table->string('celular', 30)->nullable();
            }
            if (!Schema::hasColumn('proveedores', 'email')) {
                $table->string('email', 150)->nullable();
            }
            if (!Schema::hasColumn('proveedores', 'direccion')) {
                $table->string('direccion', 255)->nullable();
            }
            if (!Schema::hasColumn('proveedores', 'descripcion')) {
                $table->text('descripcion')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            $table->dropColumn(['celular', 'email', 'direccion', 'descripcion']);
        });
    }
};
