<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimuladorControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Build a simulator payload like the one sent by SimuladorUI::guardarProyectoBD().
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payloadSimulador(array $overrides = []): array
    {
        return array_replace([
            'nombreEmpresa' => 'AgroSens',
            'nombreEquipo' => 'Equipo Innova',
            'integrantes' => 'Ana, Luis',
            'categoria' => '1. Sector Agroindustrial',
            'giro' => 'Procesamiento Agroalimentario y Biotecnología',
            'mercado' => 'Consumidor Final - Personas y Hogares (B2C)',
            'modeloIngresos' => 'Venta directa de producto físico / equipamiento',
            'necesidad' => 'Productividad agropecuaria, inocuidad y soberanía alimentaria',
            'escenario' => 'Conservador',
            'modalidad' => 'Un solo Producto',
            'regimen' => 'Persona Moral',
            'empleadosNomina' => 'Sí',
            'capPropioPct' => 60,
            'tmarPct' => 15,
            'tasaPrestamoPct' => 12.5,
            'inflacionPct' => 4.2,
            'vidaUtilAnios' => 5,
            'mesesCapTrabajo' => 2,
            'assets' => [
                ['id' => 1, 'cat' => '1. Activo Fijo - Maquinaria y Equipo', 'concepto' => 'Deshidratadora', 'cant' => 2, 'costo' => 50000],
                ['id' => 1732650000000, 'cat' => '2. Activo Diferido - Constitución', 'concepto' => 'Acta constitutiva', 'cant' => 1, 'costo' => 10000],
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
                ['id' => 2, 'nombre' => 'Producto B', 'costoUnit' => 20, 'precioPub' => 50, 'ventasMes' => 300],
            ],
            'resumen_metricas' => [
                'vpn' => 152345.67,
                'tir' => 0.4521,
                'viable' => true,
            ],
        ], $overrides);
    }

    public function test_guest_can_view_the_simulator(): void
    {
        $response = $this->get(route('simulador.index'));

        $response->assertOk()
            ->assertViewIs('simulador')
            ->assertViewHas('proyectos', fn ($proyectos): bool => $proyectos->isEmpty())
            ->assertSee('Iniciar Sesión');
    }

    public function test_authenticated_user_sees_only_their_own_projects_ordered_by_last_update(): void
    {
        $user = User::factory()->create();
        $antiguo = Proyecto::factory()->create(['user_id' => $user->id, 'updated_at' => now()->subDays(2)]);
        $reciente = Proyecto::factory()->create(['user_id' => $user->id, 'updated_at' => now()]);
        Proyecto::factory()->create();

        $response = $this->actingAs($user)->get(route('simulador.index'));

        $response->assertOk()
            ->assertViewHas('proyectos', fn ($proyectos): bool => $proyectos->pluck('id')->all() === [$reciente->id, $antiguo->id])
            ->assertSee('<span id="lblProyectosCount">2</span>', false);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_renders_the_simulator_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('simulador');
    }

    public function test_guest_cannot_save_a_project(): void
    {
        $response = $this->postJson(route('simulador.guardar'), $this->payloadSimulador());

        $response->assertUnauthorized();
        $this->assertDatabaseCount('proyectos', 0);
    }

    public function test_authenticated_user_can_save_a_new_project(): void
    {
        $user = User::factory()->create();
        $payload = $this->payloadSimulador();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $payload);

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['success', 'message', 'proyecto_id']);

        $proyecto = Proyecto::findOrFail($response->json('proyecto_id'));

        $this->assertSame($user->id, $proyecto->user_id);
        $this->assertSame('AgroSens', $proyecto->nombre_empresa);
        $this->assertSame('Equipo Innova', $proyecto->nombre_equipo);
        $this->assertEquals(152345.67, (float) $proyecto->vpn);
        $this->assertEquals(0.4521, (float) $proyecto->tir);
        $this->assertTrue($proyecto->es_viable);
        $this->assertSame($payload, $proyecto->datos_simulador);
    }

    public function test_metrics_default_to_zero_and_not_viable_when_missing(): void
    {
        $user = User::factory()->create();
        $payload = $this->payloadSimulador();
        unset($payload['resumen_metricas']);

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $payload);

        $response->assertOk();
        $proyecto = Proyecto::findOrFail($response->json('proyecto_id'));
        $this->assertEquals(0, (float) $proyecto->vpn);
        $this->assertEquals(0, (float) $proyecto->tir);
        $this->assertFalse($proyecto->es_viable);
    }

    public function test_saving_with_an_existing_proyecto_id_updates_that_project(): void
    {
        $user = User::factory()->create();
        $proyecto = Proyecto::factory()->create(['user_id' => $user->id, 'nombre_empresa' => 'Nombre anterior']);

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'proyecto_id' => $proyecto->id,
            'nombreEmpresa' => 'Nombre nuevo',
        ]));

        $response->assertOk()->assertJson(['success' => true, 'proyecto_id' => $proyecto->id]);
        $this->assertDatabaseCount('proyectos', 1);
        $this->assertSame('Nombre nuevo', $proyecto->fresh()->nombre_empresa);
    }

    public function test_user_cannot_overwrite_a_project_owned_by_another_user(): void
    {
        $propietario = User::factory()->create();
        $proyectoAjeno = Proyecto::factory()->create(['user_id' => $propietario->id, 'nombre_empresa' => 'Original']);
        $intruso = User::factory()->create();

        $response = $this->actingAs($intruso)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'proyecto_id' => $proyectoAjeno->id,
            'nombreEmpresa' => 'Modificado',
        ]));

        $response->assertOk();
        $this->assertNotSame($proyectoAjeno->id, $response->json('proyecto_id'));
        $this->assertSame('Original', $proyectoAjeno->fresh()->nombre_empresa);
        $this->assertSame($propietario->id, $proyectoAjeno->fresh()->user_id);
        $this->assertSame($intruso->id, Proyecto::findOrFail($response->json('proyecto_id'))->user_id);
    }

    public function test_nombre_empresa_and_nombre_equipo_are_required(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'nombreEmpresa' => '',
            'nombreEquipo' => null,
        ]));

        $response->assertUnprocessable()->assertJsonValidationErrors(['nombreEmpresa', 'nombreEquipo']);
        $this->assertDatabaseCount('proyectos', 0);
    }

    public function test_names_longer_than_150_characters_are_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'nombreEmpresa' => str_repeat('a', 151),
            'nombreEquipo' => str_repeat('b', 151),
        ]));

        $response->assertUnprocessable()->assertJsonValidationErrors(['nombreEmpresa', 'nombreEquipo']);
    }

    public function test_every_captured_field_is_stored_in_its_own_column(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador());

        $response->assertOk();
        $this->assertDatabaseHas('proyectos', [
            'id' => $response->json('proyecto_id'),
            'user_id' => $user->id,
            'integrantes' => 'Ana, Luis',
            'categoria' => '1. Sector Agroindustrial',
            'giro' => 'Procesamiento Agroalimentario y Biotecnología',
            'mercado' => 'Consumidor Final - Personas y Hogares (B2C)',
            'modelo_ingresos' => 'Venta directa de producto físico / equipamiento',
            'necesidad' => 'Productividad agropecuaria, inocuidad y soberanía alimentaria',
            'escenario' => 'Conservador',
            'modalidad' => 'Un solo Producto',
            'regimen' => 'Persona Moral',
            'empleados_nomina' => true,
            'cap_propio_pct' => 60,
            'tmar_pct' => 15,
            'tasa_prestamo_pct' => 12.5,
            'inflacion_pct' => 4.2,
            'vida_util_anios' => 5,
            'meses_cap_trabajo' => 2,
            'gasto_renta' => 10000,
            'gasto_nomina_ventas' => 6000,
            'gasto_sueldos_admin' => 4000,
            'gasto_contabilidad' => 1500,
            'gasto_servicios' => 1200,
            'gasto_marketing' => 2000,
            'gasto_mantenimiento' => 800,
            'producto_mp1' => 25,
            'producto_mp2' => 10,
            'producto_empaque' => 3,
            'producto_comision' => 2,
            'producto_mano_obra' => 5,
            'producto_precio' => 120,
            'producto_volumen_anual' => 5000,
        ]);
    }

    public function test_assets_and_catalog_items_are_stored_in_order(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador());

        $proyecto = Proyecto::findOrFail($response->json('proyecto_id'));

        $this->assertSame(
            [
                ['1. Activo Fijo - Maquinaria y Equipo', 'Deshidratadora', 2.0, 50000.0],
                ['2. Activo Diferido - Constitución', 'Acta constitutiva', 1.0, 10000.0],
            ],
            $proyecto->activos->map(fn ($a): array => [$a->categoria, $a->concepto, (float) $a->cantidad, (float) $a->costo_unitario])->all()
        );
        $this->assertSame([0, 1], $proyecto->activos->pluck('orden')->all());

        $this->assertSame(
            [
                ['Producto A', 10.0, 30.0, 100.0],
                ['Producto B', 20.0, 50.0, 300.0],
            ],
            $proyecto->productos->map(fn ($p): array => [$p->nombre, (float) $p->costo_unitario, (float) $p->precio_publico, (float) $p->ventas_mes])->all()
        );
    }

    public function test_updating_a_project_replaces_its_assets_and_catalog_items(): void
    {
        $user = User::factory()->create();
        $primero = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador());
        $proyectoId = $primero->json('proyecto_id');

        $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'proyecto_id' => $proyectoId,
            'assets' => [
                ['id' => 9, 'cat' => '1. Activo Fijo - Equipo de Cómputo', 'concepto' => 'Laptop', 'cant' => 3, 'costo' => 18000],
            ],
            'catalogItems' => [],
        ]))->assertOk();

        $proyecto = Proyecto::findOrFail($proyectoId);
        $this->assertSame(['Laptop'], $proyecto->activos->pluck('concepto')->all());
        $this->assertCount(0, $proyecto->productos);
        $this->assertDatabaseCount('proyecto_activos', 1);
        $this->assertDatabaseCount('proyecto_productos', 0);
    }

    public function test_unanswered_options_are_stored_as_null(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'categoria' => '',
            'regimen' => '',
            'empleadosNomina' => '',
        ]));

        $response->assertOk();
        $proyecto = Proyecto::findOrFail($response->json('proyecto_id'));
        $this->assertNull($proyecto->categoria);
        $this->assertNull($proyecto->regimen);
        $this->assertNull($proyecto->empleados_nomina);
    }

    public function test_no_on_empleados_nomina_is_stored_as_false(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador(['empleadosNomina' => 'No']));

        $this->assertFalse(Proyecto::findOrFail($response->json('proyecto_id'))->empleados_nomina);
    }

    public function test_invalid_options_and_amounts_are_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'escenario' => 'Catastrófico',
            'modalidad' => 'Otro',
            'regimen' => 'Sin régimen',
            'empleadosNomina' => 'Tal vez',
            'capPropioPct' => 120,
            'gastosFijos' => ['renta' => -5],
            'assets' => [['id' => 1, 'cat' => 'Inventada', 'concepto' => 'X', 'cant' => -1, 'costo' => 10]],
        ]));

        $response->assertUnprocessable()->assertJsonValidationErrors([
            'escenario',
            'modalidad',
            'regimen',
            'empleadosNomina',
            'capPropioPct',
            'gastosFijos.renta',
            'assets.0.cat',
            'assets.0.cant',
        ]);
        $this->assertDatabaseCount('proyectos', 0);
    }

    public function test_soft_deleting_a_project_keeps_its_assets_and_catalog_items(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador());

        Proyecto::findOrFail($response->json('proyecto_id'))->delete();

        $this->assertDatabaseCount('proyecto_activos', 2);
        $this->assertDatabaseCount('proyecto_productos', 2);
    }

    public function test_force_deleting_a_project_deletes_its_assets_and_catalog_items(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador());

        Proyecto::findOrFail($response->json('proyecto_id'))->forceDelete();

        $this->assertDatabaseCount('proyectos', 0);
        $this->assertDatabaseCount('proyecto_activos', 0);
        $this->assertDatabaseCount('proyecto_productos', 0);
    }

    public function test_saving_with_the_id_of_a_trashed_project_creates_a_new_one(): void
    {
        $user = User::factory()->create();
        $enPapelera = Proyecto::factory()->create(['user_id' => $user->id, 'nombre_empresa' => 'En papelera']);
        $enPapelera->delete();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador([
            'proyecto_id' => $enPapelera->id,
        ]));

        $response->assertOk();
        $this->assertNotSame($enPapelera->id, $response->json('proyecto_id'));
        $this->assertSoftDeleted($enPapelera->fresh());
        $this->assertSame('En papelera', Proyecto::withTrashed()->findOrFail($enPapelera->id)->nombre_empresa);
    }

    public function test_trashed_projects_are_not_counted_in_the_simulator_page(): void
    {
        $user = User::factory()->create();
        Proyecto::factory()->count(2)->create(['user_id' => $user->id]);
        Proyecto::factory()->create(['user_id' => $user->id])->delete();

        $this->actingAs($user)->get(route('simulador.index'))
            ->assertOk()
            ->assertSee('<span id="lblProyectosCount">2</span>', false);
    }

    public function test_validation_messages_are_in_spanish(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('simulador.guardar'), $this->payloadSimulador(['capPropioPct' => 150]));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['capPropioPct' => 'El campo Capital propio (%) debe estar entre 0 y 100.']);
    }
}
