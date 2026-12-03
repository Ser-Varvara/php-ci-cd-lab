<?php

namespace Tests\Feature;

use App\Models\BookCopy;
use App\Models\User;
use App\Services\LibraryService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_last_copy_becomes_unavailable_and_available_after_return(): void
    {
        $librarian = User::factory()->create(['role' => 'librarian']);
        $reader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create([
            'status' => 'available',
        ]);

        $service = app(LibraryService::class);

        $loan = $service->create('loans', [
            'user_id' => $reader->id,
            'book_copy_id' => $copy->id,
            'loan_date' => today()->toDateString(),
            'due_date' => today()->addDays(14)->toDateString(),
            'return_date' => null,
        ], $librarian);

        $this->assertSame('borrowed', $copy->fresh()->status);

        $this->assertSame(0, $copy->book->copies()
            ->where('status', 'available')->count());

        $service->returnLoan($loan);

        $this->assertSame('available', $copy->fresh()->status);
        $this->assertNotNull($loan->fresh()->return_date);

        $this->assertSame(1, $copy->book->copies()
            ->where('status', 'available')->count());
    }

    public function test_copy_cannot_be_borrowed_twice(): void
    {
        $librarian = User::factory()->create(['role' => 'librarian']);
        $reader = User::factory()->create(['role' => 'reader']);

        $copy = BookCopy::factory()->create([
            'status' => 'available',
        ]);

        $service = app(LibraryService::class);

        $data = [
            'user_id' => $reader->id,
            'book_copy_id' => $copy->id,
            'loan_date' => today()->toDateString(),
            'due_date' => today()->addDays(14)->toDateString(),
            'return_date' => null,
        ];

        $service->create('loans', $data, $librarian);

        $this->expectException(DomainException::class);

        $service->create('loans', $data, $librarian);
    }
}
