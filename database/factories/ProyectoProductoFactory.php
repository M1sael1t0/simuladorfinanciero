<?php

namespace Database\Factories;

use App\Models\Proyecto;
use App\Models\ProyectoProducto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProyectoProducto>
 */
class ProyectoProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $costo = fake()->randomFloat(2, 10, 500);

        return [
            'proyecto_id' => Proyecto::factory(),
            'orden' => 0,
            'nombre' => fake()->words(2, true),
            'costo_unitario' => $costo,
            'precio_publico' => round($costo * fake()->randomFloat(2, 1.2, 3), 2),
            'ventas_mes' => fake()->numberBetween(10, 1000),
        ];
    }
}
