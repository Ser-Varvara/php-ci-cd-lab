<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_book(): void
    {
        $this->postJson('/books', [])
            ->assertStatus(401);
    }

    public function test_reader_cannot_create_book(): void
    {
        $user = User::factory()->create([
            'role' => 'reader',
        ]);

        $this->actingAs($user)
            ->postJson('/books', [])
            ->assertStatus(403);
    }

    public function test_librarian_can_create_book(): void
    {
        $user = User::factory()->create([
            'role' => 'librarian',
        ]);

        $category = Category::factory()->create();

        $this->actingAs($user)
            ->postJson('/books', [
                'title' => 'Енеїда',
                'isbn' => '9781234567890',
                'publicationYear' => 2022,
                'description' => 'Поема',
                'category_id' => $category->id,
            ])
            ->assertStatus(201);

        $this->assertDatabaseHas('books', [
            'title' => 'Енеїда',
            'user_id' => $user->id,
        ]);
    }
}
