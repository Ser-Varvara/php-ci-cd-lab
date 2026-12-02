<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_book(): void
    {
        $this->postJson('/api/v1/books', [])
            ->assertStatus(401);
    }

    public function test_user_cannot_delete_another_users_book(): void
    {
        $owner = User::factory()->create([
            'role' => 'librarian',
        ]);

        $intruder = User::factory()->create([
            'role' => 'librarian',
        ]);

        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'category_id' => Category::factory()->create()->id,
        ]);

        Sanctum::actingAs($intruder);

        $this->deleteJson("/api/v1/books/{$book->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/books/create')
            ->assertRedirect('/login');
    }

    public function test_user_cannot_edit_another_users_book_via_web(): void
    {
        $owner = User::factory()->create([
            'role' => 'librarian',
        ]);

        $intruder = User::factory()->create([
            'role' => 'librarian',
        ]);

        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'category_id' => Category::factory()->create()->id,
        ]);

        $this->actingAs($intruder)
            ->get("/books/{$book->id}/edit")
            ->assertStatus(403);
    }

    public function test_librarian_can_create_book_via_api(): void
    {
        $user = User::factory()->create([
            'role' => 'librarian',
        ]);

        $category = Category::factory()->create();
        $author = Author::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/books', [
            'title' => 'Тестова книга',
            'isbn' => 'LAB8-TEST-001',
            'year' => 2026,
            'description' => 'Тестування API',
            'category_id' => $category->id,
            'authors' => [$author->id],
        ])->assertStatus(201);

        $this->assertDatabaseHas('books', [
            'isbn' => 'LAB8-TEST-001',
            'user_id' => $user->id,
        ]);
    }
}
