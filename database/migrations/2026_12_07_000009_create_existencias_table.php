<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('existencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->enum('ubicacion', ['BODEGA', 'ESTANTE'])->default('ESTANTE');
            $table->decimal('cantidad', 14, 3)->default(0);
            $table->date('fecha_caducidad')->nullable();
            $table->timestamps();
            $table->unique(['producto_id', 'ubicacion']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('existencias');
    }
};
