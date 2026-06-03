<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'      => $this->faker->word(),
            'descripcion' => $this->faker->sentence(),
            'precio'      => $this->faker->randomFloat(2, 10, 500),
            'stock'       => $this->faker->numberBetween(1, 100),
            'imagen'      => null, // Puedes dejarlo nulo por ahora
        ];
    }
}