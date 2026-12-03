<?php

namespace Tests\Feature;

use App\Models\BookCopy;
use App\Models\Reservation;
use App\Models\User;
use App\Services\LibraryService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function reserve(User $reader, BookCopy $copy): Reservation
    {
        return app(LibraryService::class)->create('reservations', [
            'user_id' => $reader->id,
            'book_id' => $copy->book_id,
            'reservation_date' => today()->toDateString(),
            'status' => 'pending',
        ], $reader);
    }

    public function test_reader_can_reserve_available_book(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $copy = BookCopy::factory()->create(['status' => 'available']);

        $this->actingAs($reader)->post('/reservations', [
            'book_id' => $copy->book_id,
        ])->assertRedirect('/reservations');

        $this->assertDatabaseHas('reservations', [
            'user_id' => $reader->id,
            'book_id' => $copy->book_id,
            'status' => 'pending',
        ]);
    }

    public function test_duplicate_reservation_is_rejected(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $copy = BookCopy::factory()->create(['status' => 'available']);

        $this->reserve($reader, $copy);

        $this->expectException(DomainException::class);

        $this->reserve($reader, $copy);
    }

    public function test_unavailable_book_cannot_be_reserved(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $copy = BookCopy::factory()->create(['status' => 'borrowed']);

        $this->expectException(DomainException::class);

        $this->reserve($reader, $copy);
    }

    public function test_librarian_can_confirm_and_fulfill_reservation(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $librarian = User::factory()->create(['role' => 'librarian']);
        $copy = BookCopy::factory()->create(['status' => 'available']);

        $reservation = $this->reserve($reader, $copy);

        $this->actingAs($librarian)
            ->post('/reservations/'.$reservation->id.'/confirm')
            ->assertRedirect();

        $this->assertSame('confirmed', $reservation->fresh()->status);

        $this->post('/reservations/'.$reservation->id.'/fulfill')
            ->assertRedirect();

        $this->assertSame('completed', $reservation->fresh()->status);
        $this->assertSame('borrowed', $copy->fresh()->status);

        $this->assertDatabaseHas('loans', [
            'user_id' => $reader->id,
            'book_copy_id' => $copy->id,
            'return_date' => null,
        ]);
    }

    public function test_reader_can_cancel_own_reservation(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $copy = BookCopy::factory()->create(['status' => 'available']);

        $reservation = $this->reserve($reader, $copy);

        $this->actingAs($reader)
            ->post('/reservations/'.$reservation->id.'/cancel')
            ->assertRedirect();

        $this->assertSame('cancelled', $reservation->fresh()->status);
    }

    public function test_reader_cannot_cancel_another_reservation(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $otherReader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create(['status' => 'available']);
        $reservation = $this->reserve($otherReader, $copy);

        $this->actingAs($reader)
            ->post('/reservations/'.$reservation->id.'/cancel')
            ->assertForbidden();

        $this->assertSame('pending', $reservation->fresh()->status);
    }

    public function test_confirmed_reservation_protects_last_copy(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $otherReader = User::factory()->create(['role' => 'reader']);
        $librarian = User::factory()->create(['role' => 'librarian']);

        $copy = BookCopy::factory()->create(['status' => 'available']);
        $reservation = $this->reserve($reader, $copy);

        $service = app(LibraryService::class);
        $service->confirmReservation($reservation);

        $this->expectException(DomainException::class);

        $service->create('loans', [
            'user_id' => $otherReader->id,
            'book_copy_id' => $copy->id,
            'loan_date' => today()->toDateString(),
            'due_date' => today()->addDays(14)->toDateString(),
            'return_date' => null,
        ], $librarian);
    }

    public function test_reader_account_displays_only_own_records(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $otherReader = User::factory()->create(['role' => 'reader']);

        $ownCopy = BookCopy::factory()->create(['status' => 'available']);
        $otherCopy = BookCopy::factory()->create(['status' => 'available']);

        $ownCopy->book->update(['title' => 'Моя тестова книга']);
        $otherCopy->book->update(['title' => 'Чужа тестова книга']);

        $this->reserve($reader, $ownCopy);
        $this->reserve($otherReader, $otherCopy);

        $this->actingAs($reader)
            ->get('/my-account')
            ->assertOk()
            ->assertSee('Моя тестова книга')
            ->assertDontSee('Чужа тестова книга');
    }

    public function test_reader_cannot_confirm_reservation(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $copy = BookCopy::factory()->create(['status' => 'available']);

        $reservation = $this->reserve($reader, $copy);

        $this->actingAs($reader)
            ->post('/reservations/'.$reservation->id.'/confirm')
            ->assertForbidden();
    }
}
