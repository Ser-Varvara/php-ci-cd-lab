<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendBookCreatedNotificationJob;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_creates_book_with_authors_and_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'librarian']);
        $category = Category::factory()->create();
        $authors = Author::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/books', [
            'title' => 'Тестова книга',
            'isbn' => 'LAB9-001',
            'year' => 2026,
            'description' => 'Тестування сервісу',
            'category_id' => $category->id,
            'authors' => $authors->modelKeys(),
        ])->assertStatus(201)
            ->assertJsonPath('data.title', 'Тестова книга');

        $this->assertDatabaseHas('books', [
            'isbn' => 'LAB9-001',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseCount('author_book', 2);

        Queue::assertPushed(SendBookCreatedNotificationJob::class);
    }

    public function test_web_and_api_produce_equivalent_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'librarian']);
        $category = Category::factory()->create();
        $author = Author::factory()->create();

        $data = [
            'title' => 'Однакова книга',
            'isbn' => 'LAB9-WEB',
            'year' => 2026,
            'description' => 'Перевірка DRY',
            'category_id' => $category->id,
            'authors' => [$author->id],
        ];

        $this->actingAs($user)
            ->post('/books/create', $data)
            ->assertRedirect(route('books.index'));

        Sanctum::actingAs($user);

        $data['isbn'] = 'LAB9-API';

        $this->postJson('/api/v1/books', $data)
            ->assertStatus(201);

        $web = Book::where('isbn', 'LAB9-WEB')->firstOrFail();
        $api = Book::where('isbn', 'LAB9-API')->firstOrFail();

        $fields = ['title', 'year', 'description', 'category_id', 'user_id'];

        $this->assertSame(
            $web->only($fields),
            $api->only($fields)
        );

        $this->assertSame(
            $web->authors->modelKeys(),
            $api->authors->modelKeys()
        );

        $this->assertDatabaseCount('books', 2);

        Queue::assertPushed(SendBookCreatedNotificationJob::class, 2);
    }

    public function test_invalid_data_does_not_create_book(): void
    {
        Queue::fake();

        Sanctum::actingAs(
            User::factory()->create(['role' => 'librarian'])
        );

        $this->postJson('/api/v1/books', [])
            ->assertStatus(422);

        $this->assertDatabaseCount('books', 0);

        Queue::assertNothingPushed();
    }
}
