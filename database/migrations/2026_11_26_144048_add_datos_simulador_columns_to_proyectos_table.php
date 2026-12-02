<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Columnas para cada dato capturado en el simulador (SimuladorData / SimuladorUI).
     */
    public function up(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            // Etapa 1: Identidad
            $table->text('integrantes')->nullable()->after('nombre_equipo');

            // Etapa 2: Perfil estratégico
            $table->string('categoria', 150)->nullable()->after('integrantes');
            $table->string('giro', 150)->nullable()->after('categoria');
            $table->string('mercado', 150)->nullable()->after('giro');
            $table->string('modelo_ingresos', 150)->nullable()->after('mercado');
            $table->string('necesidad', 150)->nullable()->after('modelo_ingresos');
            $table->string('escenario', 20)->default('Conservador')->after('necesidad');
            $table->string('modalidad', 40)->default('Un solo Producto')->after('escenario');
            $table->string('regimen', 60)->nullable()->after('modalidad');
            $table->boolean('empleados_nomina')->nullable()->after('regimen');

            // Etapa 3: Supuestos financieros
            $table->decimal('cap_propio_pct', 5, 2)->default(0)->after('empleados_nomina');
            $table->decimal('tmar_pct', 6, 2)->default(0)->after('cap_propio_pct');
            $table->decimal('tasa_prestamo_pct', 6, 2)->default(0)->after('tmar_pct');
            $table->decimal('inflacion_pct', 6, 2)->default(0)->after('tasa_prestamo_pct');
            $table->unsignedTinyInteger('vida_util_anios')->default(1)->after('inflacion_pct');
            $table->unsignedTinyInteger('meses_cap_trabajo')->default(0)->after('vida_util_anios');

            // Etapa 5: Gastos fijos mensuales
            $table->decimal('gasto_renta', 14, 2)->default(0)->after('meses_cap_trabajo');
            $table->decimal('gasto_nomina_ventas', 14, 2)->default(0)->after('gasto_renta');
            $table->decimal('gasto_sueldos_admin', 14, 2)->default(0)->after('gasto_nomina_ventas');
            $table->decimal('gasto_contabilidad', 14, 2)->default(0)->after('gasto_sueldos_admin');
            $table->decimal('gasto_servicios', 14, 2)->default(0)->after('gasto_contabilidad');
            $table->decimal('gasto_marketing', 14, 2)->default(0)->after('gasto_servicios');
            $table->decimal('gasto_mantenimiento', 14, 2)->default(0)->after('gasto_marketing');

            // Etapa 6.1: Costos y precio de un solo producto
            $table->decimal('producto_mp1', 14, 2)->default(0)->after('gasto_mantenimiento');
            $table->decimal('producto_mp2', 14, 2)->default(0)->after('producto_mp1');
            $table->decimal('producto_empaque', 14, 2)->default(0)->after('producto_mp2');
            $table->decimal('producto_comision', 14, 2)->default(0)->after('producto_empaque');
            $table->decimal('producto_mano_obra', 14, 2)->default(0)->after('producto_comision');
            $table->decimal('producto_precio', 14, 2)->default(0)->after('producto_mano_obra');
            $table->decimal('producto_volumen_anual', 14, 2)->default(0)->after('producto_precio');

            $table->index(['user_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'updated_at']);
            $table->dropColumn([
                'integrantes',
                'categoria', 'giro', 'mercado', 'modelo_ingresos', 'necesidad',
                'escenario', 'modalidad', 'regimen', 'empleados_nomina',
                'cap_propio_pct', 'tmar_pct', 'tasa_prestamo_pct', 'inflacion_pct',
                'vida_util_anios', 'meses_cap_trabajo',
                'gasto_renta', 'gasto_nomina_ventas', 'gasto_sueldos_admin', 'gasto_contabilidad',
                'gasto_servicios', 'gasto_marketing', 'gasto_mantenimiento',
                'producto_mp1', 'producto_mp2', 'producto_empaque', 'producto_comision',
                'producto_mano_obra', 'producto_precio', 'producto_volumen_anual',
            ]);
        });
    }
};
