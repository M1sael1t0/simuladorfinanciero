<?php

namespace Database\Factories;

use App\Http\Requests\GuardarProyectoRequest;
use App\Models\Proyecto;
use App\Models\ProyectoActivo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProyectoActivo>
 */
class ProyectoActivoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'proyecto_id' => Proyecto::factory(),
            'orden' => 0,
            'categoria' => fake()->randomElement(GuardarProyectoRequest::CATEGORIAS_ACTIVO),
            'concepto' => fake()->words(3, true),
            'cantidad' => fake()->numberBetween(1, 10),
            'costo_unitario' => fake()->randomFloat(2, 500, 200000),
        ];
    }
}
