<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Papelera de proyectos: al eliminar solo se marca deleted_at, y el proyecto se puede restaurar.
     * Sus activos y productos se conservan; la cascada de las tablas hijas solo actúa con forceDelete().
     */
    public function up(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
