<?php

namespace Database\Factories;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proyecto>
 */
class ProyectoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombreEmpresa = fake()->company();
        $nombreEquipo = fake()->words(2, true);

        return [
            'user_id' => User::factory(),
            'nombre_empresa' => $nombreEmpresa,
            'nombre_equipo' => $nombreEquipo,
            'vpn' => fake()->randomFloat(2, -500000, 500000),
            'tir' => fake()->randomFloat(4, -0.5, 1),
            'es_viable' => fake()->boolean(),
            'datos_simulador' => [
                'nombreEmpresa' => $nombreEmpresa,
                'nombreEquipo' => $nombreEquipo,
                'escenario' => 'Conservador',
            ],
        ];
    }

    /**
     * Indicate that the project is financially viable.
     */
    public function viable(): static
    {
        return $this->state(fn (array $attributes): array => [
            'vpn' => 125000.50,
            'tir' => 0.2350,
            'es_viable' => true,
        ]);
    }

    /**
     * Indicate that the project is not financially viable.
     */
    public function noViable(): static
    {
        return $this->state(fn (array $attributes): array => [
            'vpn' => -45000.00,
            'tir' => 0.0500,
            'es_viable' => false,
        ]);
    }
}
