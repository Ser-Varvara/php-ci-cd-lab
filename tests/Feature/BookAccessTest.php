<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_header_is_blocked(): void
    {
        $response = $this->postJson('/books', [
            'title' => 'Енеїда',
            'isbn' => '9789660100035',
            'publicationYear' => 2022,
            'description' => 'Поема',
        ]);

        $response->assertStatus(403)
            ->assertJson(['status' => 'error']);
    }

    public function test_request_with_header_is_allowed(): void
    {
        $category = Category::factory()->create();

        $response = $this->withHeaders([
            'X-Librarian-Id' => '1',
        ])->postJson('/books', [
            'title' => 'Енеїда',
            'isbn' => '9789660100035',
            'publicationYear' => 2022,
            'description' => 'Поема',
            'category_id' => $category->id,
        ]);

        $response->assertStatus(201);
        $response->assertHeader('X-Security-Policy', 'Enforced');

        $this->assertDatabaseHas('books', [
            'title' => 'Енеїда',
            'year' => 2022,
        ]);
    }
}
