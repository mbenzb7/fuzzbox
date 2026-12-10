<?php

namespace Database\Factories;

use App\Models\Figure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Figure>
 */
class FigureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'  => fake()->words(3, true),
            'price' => fake()->numberBetween(20, 3000),
            'stock' => fake()->numberBetween(0, 20),
        ];
    }
}
