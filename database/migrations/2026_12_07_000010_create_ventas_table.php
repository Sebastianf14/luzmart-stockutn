<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('metodo_pago', 30)->default('EFECTIVO');
            $table->decimal('total', 14, 2);
            $table->decimal('costo_total', 14, 2)->default(0);
            $table->decimal('recibido', 14, 2)->nullable();
            $table->decimal('cambio', 14, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('venta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos');
            $table->decimal('cantidad', 14, 3);
            $table->decimal('precio_unitario', 14, 2);
            $table->decimal('costo_unitario', 14, 4)->default(0);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('venta_detalles');
        Schema::dropIfExists('ventas');
    }
};
