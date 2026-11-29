<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookCopyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'inventory_number' => fake()->unique()->numerify('INV-######'),
            'status' => 'available',
            'location' => fake()->numerify('Shelf ##'),
        ];
    }
}
