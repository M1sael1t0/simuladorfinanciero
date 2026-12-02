<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Partidas de inversión de la Etapa 4 (SimuladorData.assets).
     */
    public function up(): void
    {
        Schema::create('proyecto_activos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->unsignedSmallInteger('orden')->default(0);
            $table->string('categoria', 60);
            $table->string('concepto', 150)->nullable();
            $table->decimal('cantidad', 12, 2)->default(0);
            $table->decimal('costo_unitario', 14, 2)->default(0);
            $table->timestamps();

            $table->index(['proyecto_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyecto_activos');
    }
};
