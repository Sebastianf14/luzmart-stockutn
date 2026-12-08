<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores');
            $table->string('sku', 40)->unique();
            $table->string('codigo_barras', 50)->nullable()->unique();
            $table->string('nombre', 150);
            $table->string('unidad_base', 30)->default('Unidad');
            $table->string('presentacion', 60)->default('Unidad');
            $table->decimal('costo_unitario', 14, 4)->nullable();
            $table->decimal('precio_venta', 14, 2);
            $table->integer('stock_minimo')->default(5);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('productos');
    }
};
