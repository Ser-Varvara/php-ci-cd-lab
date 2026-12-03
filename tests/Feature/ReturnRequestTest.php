<?php

namespace Tests\Feature;

use App\Models\BookCopy;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnRequestTest extends TestCase
{
    use RefreshDatabase;

    private function createLoan(User $reader): Loan
    {
        $copy = BookCopy::factory()->create([
            'status' => 'borrowed',
        ]);

        return Loan::factory()->create([
            'user_id' => $reader->id,
            'book_copy_id' => $copy->id,
            'loan_date' => today()->subDays(3)->toDateString(),
            'due_date' => today()->addDays(7)->toDateString(),
            'return_date' => null,
        ]);
    }

    public function test_reader_can_request_return(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $loan = $this->createLoan($reader);

        $this->actingAs($reader)
            ->post('/loans/'.$loan->id.'/request-return')
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($loan->fresh()->return_requested_at);
        $this->assertNull($loan->fresh()->return_date);
        $this->assertSame('borrowed', $loan->bookCopy->fresh()->status);
    }

    public function test_reader_cannot_request_another_users_return(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $other = User::factory()->create(['role' => 'reader']);

        $loan = $this->createLoan($other);

        $this->actingAs($reader)
            ->post('/loans/'.$loan->id.'/request-return')
            ->assertForbidden();

        $this->assertNull($loan->fresh()->return_requested_at);
    }

    public function test_librarian_can_confirm_return(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $librarian = User::factory()->create(['role' => 'librarian']);

        $loan = $this->createLoan($reader);

        $this->actingAs($reader)
            ->post('/loans/'.$loan->id.'/request-return')
            ->assertSessionHas('success');

        $this->actingAs($librarian)
            ->post('/loans/'.$loan->id.'/return')
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($loan->fresh()->return_date);
        $this->assertSame('available', $loan->bookCopy->fresh()->status);
    }

    public function test_reader_cannot_confirm_return(): void
    {
        $reader = User::factory()->create(['role' => 'reader']);
        $loan = $this->createLoan($reader);

        $this->actingAs($reader)
            ->post('/loans/'.$loan->id.'/return')
            ->assertForbidden();

        $this->assertNull($loan->fresh()->return_date);
    }
}
