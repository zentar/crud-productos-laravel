<?php

namespace Database\Factories;

use App\Models\producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['categoria_id' => \App\Models\Categoria::factory(),
            'nombre' => $this->faker->unique()->word(3,true),
            'precio' => $this->faker->randomFloat(2, 1, 500),
            'descripcion' => $this->faker->sentence(),
            'stock' => $this->faker->numberBetween(0, 100),
            //
        ];
    }
}
