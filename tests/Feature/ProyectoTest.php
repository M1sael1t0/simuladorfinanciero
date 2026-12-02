<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProyectoTest extends TestCase
{
    use RefreshDatabase;

    public function test_datos_simulador_is_stored_as_json_and_returned_as_array(): void
    {
        $datos = [
            'nombreEmpresa' => 'AgroSens',
            'assets' => [
                ['id' => 1, 'cat' => '1. Activo Fijo - Maquinaria y Equipo', 'cant' => 2, 'costo' => 50000],
            ],
            'gastosFijos' => ['renta' => 8000],
        ];

        $proyecto = Proyecto::factory()->create(['datos_simulador' => $datos]);

        $this->assertSame($datos, $proyecto->fresh()->datos_simulador);
    }

    public function test_es_viable_is_cast_to_boolean(): void
    {
        $viable = Proyecto::factory()->viable()->create();
        $noViable = Proyecto::factory()->noViable()->create();

        $this->assertTrue($viable->fresh()->es_viable);
        $this->assertFalse($noViable->fresh()->es_viable);
    }

    public function test_projects_are_deleted_when_their_user_is_deleted(): void
    {
        $proyecto = Proyecto::factory()->create();

        User::findOrFail($proyecto->user_id)->delete();

        $this->assertModelMissing($proyecto);
    }
}
