<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Productos del catálogo ponderado de la Etapa 6.2 (SimuladorData.catalogItems).
     */
    public function up(): void
    {
        Schema::create('proyecto_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->unsignedSmallInteger('orden')->default(0);
            $table->string('nombre', 150)->nullable();
            $table->decimal('costo_unitario', 14, 2)->default(0);
            $table->decimal('precio_publico', 14, 2)->default(0);
            $table->decimal('ventas_mes', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['proyecto_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyecto_productos');
    }
};
