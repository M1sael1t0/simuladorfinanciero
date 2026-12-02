<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\ProyectoActivo;
use App\Models\ProyectoProducto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MisProyectosTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Estado completo de SimuladorData tal como lo envía SimuladorUI::guardarProyectoBD().
     *
     * @return array<string, mixed>
     */
    private function estadoSimulador(): array
    {
        return [
            'proyecto_id' => null,
            'nombreEmpresa' => 'AgroSens',
            'nombreEquipo' => 'Equipo Innova',
            'integrantes' => 'Ana, Luis',
            'categoria' => '1. Sector Agroindustrial',
            'giro' => 'Procesamiento Agroalimentario y Biotecnología',
            'mercado' => 'Consumidor Final - Personas y Hogares (B2C)',
            'modeloIngresos' => 'Venta directa de producto físico / equipamiento',
            'necesidad' => 'Productividad agropecuaria, inocuidad y soberanía alimentaria',
            'escenario' => 'Optimista',
            'modalidad' => 'Catalogo (Varios Productos)',
            'regimen' => 'RESICO (Persona Física)',
            'empleadosNomina' => 'No',
            'capPropioPct' => 60,
            'tmarPct' => 15,
            'tasaPrestamoPct' => 12.5,
            'inflacionPct' => 4.2,
            'vidaUtilAnios' => 5,
            'mesesCapTrabajo' => 2,
            'assets' => [
                ['id' => 1, 'cat' => '1. Activo Fijo - Maquinaria y Equipo', 'concepto' => 'Deshidratadora', 'cant' => 2, 'costo' => 50000],
                ['id' => 1732650000000, 'cat' => '2. Activo Diferido - Constitución', 'concepto' => 'Acta "constitutiva"', 'cant' => 1, 'costo' => 10000.5],
            ],
            'gastosFijos' => [
                'renta' => 10000,
                'nominaVentas' => 6000,
                'sueldosAdmin' => 4000,
                'contabilidad' => 1500,
                'servicios' => 1200,
                'marketing' => 2000,
                'mantenimiento' => 800,
            ],
            'singleProduct' => [
                'mp1' => 25,
                'mp2' => 10,
                'empaque' => 3,
                'comision' => 2,
                'manoObra' => 5,
                'precio' => 120,
                'volumenAnual' => 5000,
            ],
            'catalogItems' => [
                ['id' => 1, 'nombre' => 'Producto A', 'costoUnit' => 10, 'precioPub' => 30, 'ventasMes' => 100],
                ['id' => 1732650000001, 'nombre' => 'Producto B', 'costoUnit' => 20.25, 'precioPub' => 50, 'ventasMes' => 300],
            ],
        ];
    }

    public function test_guest_cannot_list_or_load_projects(): void
    {
        $proyecto = Proyecto::factory()->create();

        $this->getJson(route('simulador.proyectos.index'))->assertUnauthorized();
        $this->getJson(route('simulador.proyectos.show', $proyecto))->assertUnauthorized();
    }

    public function test_list_contains_only_the_users_projects_newest_first(): void
    {
        $user = User::factory()->create();
        $antiguo = Proyecto::factory()->viable()->create(['user_id' => $user->id, 'updated_at' => now()->subDay()]);
        $reciente = Proyecto::factory()->noViable()->create(['user_id' => $user->id, 'updated_at' => now()]);
        Proyecto::factory()->create();

        $response = $this->actingAs($user)->getJson(route('simulador.proyectos.index'));

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $reciente->id)
            ->assertJsonPath('data.0.es_viable', false)
            ->assertJsonPath('data.1.id', $antiguo->id)
            ->assertJsonPath('data.1.es_viable', true)
            ->assertJsonStructure(['data' => [['id', 'nombre_empresa', 'nombre_equipo', 'escenario', 'vpn', 'tir', 'es_viable', 'actualizado']]]);
    }

    public function test_list_is_empty_for_a_user_without_projects(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson(route('simulador.proyectos.index'))
            ->assertOk()
            ->assertExactJson(['data' => []]);
    }

    public function test_a_saved_project_loads_back_with_the_same_simulator_state(): void
    {
        $user = User::factory()->create();
        $estado = $this->estadoSimulador();

        $guardado = $this->actingAs($user)->postJson(route('simulador.guardar'), [
            ...$estado,
            'resumen_metricas' => ['vpn' => 1000, 'tir' => 0.2, 'viable' => true],
        ]);
        $proyectoId = $guardado->json('proyecto_id');

        $response = $this->actingAs($user)->getJson(route('simulador.proyectos.show', $proyectoId));

        $esperado = [
            ...$estado,
            'proyecto_id' => $proyectoId,
            'assets' => array_map(fn (array $a, int $i): array => [...$a, 'id' => $i + 1], $estado['assets'], array_keys($estado['assets'])),
            'catalogItems' => array_map(fn (array $p, int $i): array => [...$p, 'id' => $i + 1], $estado['catalogItems'], array_keys($estado['catalogItems'])),
        ];

        $response->assertOk();
        $this->assertEquals($esperado, $response->json('data'));
    }

    public function test_unanswered_options_load_as_empty_strings(): void
    {
        $user = User::factory()->create();
        $proyecto = Proyecto::factory()->create([
            'user_id' => $user->id,
            'categoria' => null,
            'regimen' => null,
            'empleados_nomina' => null,
            'integrantes' => null,
        ]);
        ProyectoActivo::factory()->create(['proyecto_id' => $proyecto->id, 'concepto' => null]);

        $response = $this->actingAs($user)->getJson(route('simulador.proyectos.show', $proyecto));

        $response->assertOk()
            ->assertJsonPath('data.categoria', '')
            ->assertJsonPath('data.regimen', '')
            ->assertJsonPath('data.empleadosNomina', '')
            ->assertJsonPath('data.integrantes', '')
            ->assertJsonPath('data.assets.0.concepto', '')
            ->assertJsonPath('data.catalogItems', []);
    }

    public function test_numeric_fields_are_returned_as_numbers(): void
    {
        $user = User::factory()->create();
        $proyecto = Proyecto::factory()->create(['user_id' => $user->id, 'gasto_renta' => 8500.75, 'vida_util_anios' => 3]);

        $data = $this->actingAs($user)->getJson(route('simulador.proyectos.show', $proyecto))->json('data');

        $this->assertIsFloat($data['gastosFijos']['renta']);
        $this->assertEquals(8500.75, $data['gastosFijos']['renta']);
        $this->assertSame(3, $data['vidaUtilAnios']);
    }

    public function test_user_cannot_load_a_project_owned_by_another_user(): void
    {
        $user = User::factory()->create();
        $ajeno = Proyecto::factory()->create();

        $this->actingAs($user)->getJson(route('simulador.proyectos.show', $ajeno))->assertNotFound();
    }

    public function test_loading_a_missing_project_returns_not_found(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson(route('simulador.proyectos.show', 999))->assertNotFound();
    }

    public function test_simulator_page_includes_the_projects_modal_only_for_authenticated_users(): void
    {
        $this->get(route('simulador.index'))->assertDontSee('id="proyectosModal"', false);

        $user = User::factory()->create();
        Proyecto::factory()->count(3)->create(['user_id' => $user->id]);

        $this->actingAs($user)->get(route('simulador.index'))
            ->assertSee('id="proyectosModal"', false)
            ->assertSee('<span id="lblProyectosCount">3</span>', false);
    }

    public function test_guest_cannot_delete_a_project(): void
    {
        $proyecto = Proyecto::factory()->create();

        $this->deleteJson(route('simulador.proyectos.destroy', $proyecto))->assertUnauthorized();

        $this->assertModelExists($proyecto);
    }

    public function test_deleting_sends_the_project_to_the_trash_and_keeps_its_assets_and_products(): void
    {
        $user = User::factory()->create();
        $proyecto = Proyecto::factory()->create(['user_id' => $user->id, 'nombre_empresa' => 'AgroSens']);
        $otroPropio = Proyecto::factory()->create(['user_id' => $user->id]);
        ProyectoActivo::factory()->count(2)->create(['proyecto_id' => $proyecto->id]);
        ProyectoProducto::factory()->create(['proyecto_id' => $proyecto->id]);
        ProyectoActivo::factory()->create(['proyecto_id' => $otroPropio->id]);

        $response = $this->actingAs($user)->deleteJson(route('simulador.proyectos.destroy', $proyecto));

        $response->assertOk()->assertExactJson([
            'success' => true,
            'message' => 'Proyecto "AgroSens" enviado a la papelera.',
            'total' => 1,
        ]);
        $this->assertSoftDeleted($proyecto);
        $this->assertNotSoftDeleted($otroPropio);
        $this->assertDatabaseCount('proyecto_activos', 3);
        $this->assertDatabaseCount('proyecto_productos', 1);
    }

    public function test_user_cannot_delete_a_project_owned_by_another_user(): void
    {
        $user = User::factory()->create();
        $ajeno = Proyecto::factory()->create();

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.destroy', $ajeno))->assertNotFound();

        $this->assertModelExists($ajeno);
    }

    public function test_deleting_a_missing_project_returns_not_found(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.destroy', 999))->assertNotFound();
    }

    public function test_deleted_project_no_longer_appears_in_the_list(): void
    {
        $user = User::factory()->create();
        $borrado = Proyecto::factory()->create(['user_id' => $user->id]);
        $conservado = Proyecto::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.destroy', $borrado))->assertOk();

        $this->actingAs($user)->getJson(route('simulador.proyectos.index'))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $conservado->id);
    }

    public function test_guest_cannot_see_or_restore_the_trash(): void
    {
        $proyecto = Proyecto::factory()->create();
        $proyecto->delete();

        $this->getJson(route('simulador.proyectos.papelera'))->assertUnauthorized();
        $this->postJson(route('simulador.proyectos.restore', $proyecto))->assertUnauthorized();
        $this->assertSoftDeleted($proyecto);
    }

    public function test_trash_lists_only_the_users_deleted_projects_newest_first(): void
    {
        $user = User::factory()->create();
        Proyecto::factory()->create(['user_id' => $user->id]);
        $antiguo = Proyecto::factory()->create(['user_id' => $user->id]);
        $reciente = Proyecto::factory()->create(['user_id' => $user->id]);
        $antiguo->delete();
        $antiguo->forceFill(['deleted_at' => now()->subDay()])->saveQuietly();
        $reciente->delete();
        Proyecto::factory()->create()->delete();

        $response = $this->actingAs($user)->getJson(route('simulador.proyectos.papelera'));

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $reciente->id)
            ->assertJsonPath('data.1.id', $antiguo->id);
        $this->assertNotNull($response->json('data.0.eliminado'));
    }

    public function test_trashed_projects_are_hidden_from_the_list_and_cannot_be_loaded(): void
    {
        $user = User::factory()->create();
        $proyecto = Proyecto::factory()->create(['user_id' => $user->id]);
        $proyecto->delete();

        $this->actingAs($user)->getJson(route('simulador.proyectos.index'))->assertExactJson(['data' => []]);
        $this->actingAs($user)->getJson(route('simulador.proyectos.show', $proyecto))->assertNotFound();
        $this->actingAs($user)->deleteJson(route('simulador.proyectos.destroy', $proyecto))->assertNotFound();
    }

    public function test_user_can_restore_a_project_with_all_its_data(): void
    {
        $user = User::factory()->create();
        $guardado = $this->actingAs($user)->postJson(route('simulador.guardar'), [
            ...$this->estadoSimulador(),
            'resumen_metricas' => ['vpn' => 1000, 'tir' => 0.2, 'viable' => true],
        ]);
        $proyectoId = $guardado->json('proyecto_id');
        $antes = $this->actingAs($user)->getJson(route('simulador.proyectos.show', $proyectoId))->json('data');

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.destroy', $proyectoId))->assertOk();
        $response = $this->actingAs($user)->postJson(route('simulador.proyectos.restore', $proyectoId));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Proyecto "AgroSens" recuperado.')
            ->assertJsonPath('total', 1)
            ->assertJsonPath('proyecto.id', $proyectoId)
            ->assertJsonPath('proyecto.eliminado', null);
        $this->assertNotSoftDeleted(Proyecto::findOrFail($proyectoId));
        $this->assertEquals($antes, $this->actingAs($user)->getJson(route('simulador.proyectos.show', $proyectoId))->json('data'));
        $this->actingAs($user)->getJson(route('simulador.proyectos.papelera'))->assertExactJson(['data' => []]);
    }

    public function test_user_cannot_restore_a_project_owned_by_another_user(): void
    {
        $user = User::factory()->create();
        $ajeno = Proyecto::factory()->create();
        $ajeno->delete();

        $this->actingAs($user)->postJson(route('simulador.proyectos.restore', $ajeno))->assertNotFound();

        $this->assertSoftDeleted($ajeno);
    }

    public function test_restoring_a_project_that_is_not_in_the_trash_returns_not_found(): void
    {
        $user = User::factory()->create();
        $activo = Proyecto::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->postJson(route('simulador.proyectos.restore', $activo))->assertNotFound();
        $this->actingAs($user)->postJson(route('simulador.proyectos.restore', 999))->assertNotFound();
    }

    public function test_guest_cannot_permanently_delete_a_project(): void
    {
        $proyecto = Proyecto::factory()->create();
        $proyecto->delete();

        $this->deleteJson(route('simulador.proyectos.force-destroy', $proyecto))->assertUnauthorized();

        $this->assertSoftDeleted($proyecto);
    }

    public function test_user_can_permanently_delete_a_trashed_project_with_its_assets_and_products(): void
    {
        $user = User::factory()->create();
        $borrar = Proyecto::factory()->create(['user_id' => $user->id, 'nombre_empresa' => 'AgroSens']);
        $otroEnPapelera = Proyecto::factory()->create(['user_id' => $user->id]);
        ProyectoActivo::factory()->count(2)->create(['proyecto_id' => $borrar->id]);
        ProyectoProducto::factory()->create(['proyecto_id' => $borrar->id]);
        ProyectoActivo::factory()->create(['proyecto_id' => $otroEnPapelera->id]);
        $borrar->delete();
        $otroEnPapelera->delete();

        $response = $this->actingAs($user)->deleteJson(route('simulador.proyectos.force-destroy', $borrar));

        $response->assertOk()->assertExactJson([
            'success' => true,
            'message' => 'Proyecto "AgroSens" eliminado definitivamente.',
            'papelera' => 1,
        ]);
        $this->assertNull(Proyecto::withTrashed()->find($borrar->id));
        $this->assertDatabaseMissing('proyecto_activos', ['proyecto_id' => $borrar->id]);
        $this->assertDatabaseMissing('proyecto_productos', ['proyecto_id' => $borrar->id]);
        $this->assertSoftDeleted($otroEnPapelera);
        $this->assertDatabaseCount('proyecto_activos', 1);
    }

    public function test_permanently_deleted_project_cannot_be_restored(): void
    {
        $user = User::factory()->create();
        $proyecto = Proyecto::factory()->create(['user_id' => $user->id]);
        $proyecto->delete();

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.force-destroy', $proyecto))->assertOk();

        $this->actingAs($user)->postJson(route('simulador.proyectos.restore', $proyecto))->assertNotFound();
        $this->actingAs($user)->getJson(route('simulador.proyectos.papelera'))->assertExactJson(['data' => []]);
    }

    public function test_active_projects_cannot_be_permanently_deleted(): void
    {
        $user = User::factory()->create();
        $activo = Proyecto::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.force-destroy', $activo))->assertNotFound();

        $this->assertNotSoftDeleted($activo);
    }

    public function test_user_cannot_permanently_delete_a_project_owned_by_another_user(): void
    {
        $user = User::factory()->create();
        $ajeno = Proyecto::factory()->create();
        $ajeno->delete();

        $this->actingAs($user)->deleteJson(route('simulador.proyectos.force-destroy', $ajeno))->assertNotFound();
        $this->actingAs($user)->deleteJson(route('simulador.proyectos.force-destroy', 999))->assertNotFound();

        $this->assertSoftDeleted($ajeno);
    }
}
