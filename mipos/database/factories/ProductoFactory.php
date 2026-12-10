<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Producto> */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->words(3, true),
            'descripcion' => fake()->sentence(),
            'codigo' => fake()->unique()->bothify('PROD-####-??'),
            'unidad_medida' => fake()->randomElement(['unidad', 'caja', 'metro']),
        ];
    }
}
