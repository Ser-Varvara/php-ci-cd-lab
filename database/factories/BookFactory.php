<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'isbn' => fake()->unique()->isbn13(),
            'year' => fake()->numberBetween(1900, 2026),
            'description' => fake()->paragraph(),
            'category_id' => Category::factory(),
        ];
    }
}
