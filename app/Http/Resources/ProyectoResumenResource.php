<?php

namespace App\Http\Resources;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Datos de un proyecto para el listado de "Mis Proyectos".
 *
 * @mixin Proyecto
 */
class ProyectoResumenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre_empresa' => $this->nombre_empresa,
            'nombre_equipo' => $this->nombre_equipo,
            'escenario' => $this->escenario,
            'vpn' => (float) $this->vpn,
            'tir' => (float) $this->tir,
            'es_viable' => $this->es_viable,
            'actualizado' => $this->updated_at?->toIso8601String(),
            'eliminado' => $this->deleted_at?->toIso8601String(),
        ];
    }
}
