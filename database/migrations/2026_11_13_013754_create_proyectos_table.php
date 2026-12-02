<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nombre_empresa', 150);
            $table->string('nombre_equipo', 150)->nullable();
            $table->decimal('vpn', 15, 2)->default(0);
            $table->decimal('tir', 8, 4)->default(0);
            $table->boolean('es_viable')->default(false);
            $table->json('datos_simulador');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};