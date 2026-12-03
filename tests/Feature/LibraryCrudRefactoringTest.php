<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\LibraryRecordCreatedJob;
use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LibraryCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_crud_through_api(): void
    {
        Queue::fake();

        Sanctum::actingAs(
            User::factory()->create(['role' => 'librarian'])
        );

        $this->postJson('/api/v1/authors', [
            'first_name' => 'Іван',
            'last_name' => 'Франко',
        ])->assertStatus(201);

        $author = Author::firstOrFail();

        $this->getJson('/api/v1/authors/'.$author->id)
            ->assertOk();

        $this->putJson('/api/v1/authors/'.$author->id, [
            'first_name' => 'Іван',
            'last_name' => 'Оновлений',
        ])->assertOk();

        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'last_name' => 'Оновлений',
        ]);

        $this->deleteJson('/api/v1/authors/'.$author->id)
            ->assertOk();

        $this->assertDatabaseMissing('authors', [
            'id' => $author->id,
        ]);

        Queue::assertPushed(LibraryRecordCreatedJob::class);
    }

    public function test_web_and_api_create_authors(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'librarian']);

        $this->actingAs($user)->post('/authors', [
            'first_name' => 'Леся',
            'last_name' => 'Українка',
        ])->assertRedirect('/authors');

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/authors', [
            'first_name' => 'Тарас',
            'last_name' => 'Шевченко',
        ])->assertStatus(201);

        $this->assertDatabaseCount('authors', 2);

        Queue::assertPushed(LibraryRecordCreatedJob::class, 2);
    }

    public function test_missing_author_returns_404(): void
    {
        $this->getJson('/api/v1/authors/99999')
            ->assertNotFound();
    }

    public function test_guest_cannot_create_author(): void
    {
        $this->postJson('/api/v1/authors', [])
            ->assertUnauthorized();
    }
}
