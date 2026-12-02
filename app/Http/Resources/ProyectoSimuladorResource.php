<?php

namespace App\Http\Resources;

use App\Models\Proyecto;
use App\Models\ProyectoActivo;
use App\Models\ProyectoProducto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Proyecto guardado con la misma forma que el estado de SimuladorData (public/js/SimuladorData.js),
 * para que SimuladorUI pueda cargarlo directamente en el formulario.
 *
 * @mixin Proyecto
 */
class ProyectoSimuladorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'proyecto_id' => $this->id,

            'nombreEmpresa' => $this->nombre_empresa ?? '',
            'nombreEquipo' => $this->nombre_equipo ?? '',
            'integrantes' => $this->integrantes ?? '',

            'categoria' => $this->categoria ?? '',
            'giro' => $this->giro ?? '',
            'mercado' => $this->mercado ?? '',
            'modeloIngresos' => $this->modelo_ingresos ?? '',
            'necesidad' => $this->necesidad ?? '',
            'escenario' => $this->escenario ?? 'Conservador',
            'modalidad' => $this->modalidad ?? 'Un solo Producto',
            'regimen' => $this->regimen ?? '',
            'empleadosNomina' => match ($this->empleados_nomina) {
                true => 'Sí',
                false => 'No',
                default => '',
            },

            'capPropioPct' => (float) $this->cap_propio_pct,
            'tmarPct' => (float) $this->tmar_pct,
            'tasaPrestamoPct' => (float) $this->tasa_prestamo_pct,
            'inflacionPct' => (float) $this->inflacion_pct,
            'vidaUtilAnios' => (int) $this->vida_util_anios,
            'mesesCapTrabajo' => (int) $this->meses_cap_trabajo,

            'assets' => $this->activos->values()->map(fn (ProyectoActivo $activo, int $indice): array => [
                'id' => $indice + 1,
                'cat' => $activo->categoria,
                'concepto' => $activo->concepto ?? '',
                'cant' => (float) $activo->cantidad,
                'costo' => (float) $activo->costo_unitario,
            ])->all(),

            'gastosFijos' => [
                'renta' => (float) $this->gasto_renta,
                'nominaVentas' => (float) $this->gasto_nomina_ventas,
                'sueldosAdmin' => (float) $this->gasto_sueldos_admin,
                'contabilidad' => (float) $this->gasto_contabilidad,
                'servicios' => (float) $this->gasto_servicios,
                'marketing' => (float) $this->gasto_marketing,
                'mantenimiento' => (float) $this->gasto_mantenimiento,
            ],

            'singleProduct' => [
                'mp1' => (float) $this->producto_mp1,
                'mp2' => (float) $this->producto_mp2,
                'empaque' => (float) $this->producto_empaque,
                'comision' => (float) $this->producto_comision,
                'manoObra' => (float) $this->producto_mano_obra,
                'precio' => (float) $this->producto_precio,
                'volumenAnual' => (float) $this->producto_volumen_anual,
            ],

            'catalogItems' => $this->productos->values()->map(fn (ProyectoProducto $producto, int $indice): array => [
                'id' => $indice + 1,
                'nombre' => $producto->nombre ?? '',
                'costoUnit' => (float) $producto->costo_unitario,
                'precioPub' => (float) $producto->precio_publico,
                'ventasMes' => (float) $producto->ventas_mes,
            ])->all(),
        ];
    }
}
