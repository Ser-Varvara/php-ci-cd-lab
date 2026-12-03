<?php

namespace Tests\Feature;

use App\Models\BookCopy;
use App\Models\Loan;
use App\Models\User;
use App\Services\LibraryService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCopyProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrowed_copy_cannot_be_manually_released(): void
    {
        $copy = BookCopy::factory()->create([
            'status' => 'borrowed',
        ]);

        Loan::factory()->create([
            'book_copy_id' => $copy->id,
            'return_date' => null,
        ]);

        $this->expectException(DomainException::class);

        app(LibraryService::class)->update(
            'book-copies',
            $copy,
            ['status' => 'available']
        );
    }

    public function test_reserved_copy_cannot_be_marked_lost(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create([
            'status' => 'available',
        ]);

        $service = app(LibraryService::class);

        $reservation = $service->create('reservations', [
            'user_id' => $reader->id,
            'book_id' => $copy->book_id,
            'reservation_date' => today()->toDateString(),
            'status' => 'pending',
        ], $reader);

        $service->confirmReservation($reservation);

        $this->expectException(DomainException::class);

        $service->update('book-copies', $copy, [
            'status' => 'lost',
        ]);
    }

    public function test_reserved_copy_cannot_be_deleted(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create([
            'status' => 'available',
        ]);

        $service = app(LibraryService::class);

        $reservation = $service->create('reservations', [
            'user_id' => $reader->id,
            'book_id' => $copy->book_id,
            'reservation_date' => today()->toDateString(),
            'status' => 'pending',
        ], $reader);

        $service->confirmReservation($reservation);

        $this->assertFalse(
            $service->delete('book-copies', $copy)
        );

        $this->assertDatabaseHas('book_copies', [
            'id' => $copy->id,
        ]);
    }
}
