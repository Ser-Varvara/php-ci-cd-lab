<?php

namespace Tests\Feature;

use App\Models\BookCopy;
use App\Models\User;
use App\Services\BookService;
use App\Services\LibraryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmed_reservation_reduces_free_copies(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create([
            'status' => 'available',
        ]);

        $book = $copy->book;
        $service = app(LibraryService::class);

        $this->assertSame(1, $book->free_copies_count);

        $reservation = $service->create('reservations', [
            'user_id' => $reader->id,
            'book_id' => $book->id,
            'reservation_date' => today()->toDateString(),
            'status' => 'pending',
        ], $reader);

        $this->assertSame(1, $book->fresh()->free_copies_count);

        $service->confirmReservation($reservation);

        $this->assertSame(0, $book->fresh()->free_copies_count);

        $service->cancelReservation($reservation);

        $this->assertSame(1, $book->fresh()->free_copies_count);
    }

    public function test_search_suggestions_show_free_copies(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create([
            'status' => 'available',
        ]);

        $book = $copy->book;
        $book->update(['title' => 'Тестова книга']);

        $service = app(LibraryService::class);

        $reservation = $service->create('reservations', [
            'user_id' => $reader->id,
            'book_id' => $book->id,
            'reservation_date' => today()->toDateString(),
            'status' => 'pending',
        ], $reader);

        $service->confirmReservation($reservation);

        $results = app(BookService::class)->suggestions('ТЕСТОВА');

        $this->assertCount(1, $results);
        $this->assertSame(0, $results[0]['available']);
    }
}
