<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_can_be_created(): void
    {
        $book = Book::factory()->create();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
        ]);
    }

    public function test_category_has_many_books(): void
    {
        $category = Category::factory()->create();

        Book::factory(3)->create([
            'category_id' => $category->id,
        ]);

        $this->assertCount(3, $category->books);
        $this->assertEquals(
            $category->id,
            $category->books->first()->category->id
        );
    }

    public function test_book_has_many_authors(): void
    {
        $book = Book::factory()->create();
        $authors = Author::factory(2)->create();

        $book->authors()->attach($authors->pluck('id'));

        $this->assertCount(2, $book->authors);

        $this->assertDatabaseHas('author_book', [
            'book_id' => $book->id,
            'author_id' => $authors->first()->id,
        ]);

        $this->assertTrue(
            $authors->first()->books->contains($book)
        );
    }

    public function test_book_has_many_copies(): void
    {
        $book = Book::factory()->create();

        BookCopy::factory(2)->create([
            'book_id' => $book->id,
        ]);

        $this->assertCount(2, $book->copies);
    }

    public function test_user_has_loans_and_reservations(): void
    {
        $user = User::factory()->create();

        Loan::factory()->create([
            'user_id' => $user->id,
        ]);

        Reservation::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertCount(1, $user->loans);
        $this->assertCount(1, $user->reservations);
    }

    public function test_books_index_returns_database_records(): void
    {
        Book::factory(3)->create();

        $this->getJson('/books')
            ->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_book_show_returns_related_data(): void
    {
        $book = Book::factory()->create();

        $this->getJson('/books/'.$book->id)
            ->assertStatus(200)
            ->assertJsonPath('data.id', $book->id)
            ->assertJsonStructure([
                'data' => ['category', 'authors'],
            ]);
    }

    public function test_missing_book_returns_404(): void
    {
        $this->getJson('/books/9999')
            ->assertStatus(404);
    }
}
