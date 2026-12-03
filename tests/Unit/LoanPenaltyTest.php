<?php

namespace Tests\Unit;

use App\Models\Loan;
use Tests\TestCase;

class LoanPenaltyTest extends TestCase
{
    public function test_overdue_loan_has_penalty(): void
    {
        $loan = new Loan([
            'due_date' => today()->subDays(3)->toDateString(),
        ]);

        $this->assertSame(3, $loan->overdue_days);
        $this->assertSame(15.0, $loan->penalty);
    }

    public function test_active_loan_has_no_penalty(): void
    {
        $loan = new Loan([
            'due_date' => today()->addDays(7)->toDateString(),
        ]);

        $this->assertSame(0, $loan->overdue_days);
        $this->assertSame(0.0, $loan->penalty);
    }

    public function test_returned_loan_penalty_stops_growing(): void
    {
        $loan = new Loan([
            'due_date' => today()->subDays(10)->toDateString(),
            'return_date' => today()->subDays(7)->toDateString(),
        ]);

        $this->assertSame(3, $loan->overdue_days);
        $this->assertSame(15.0, $loan->penalty);
    }

    public function test_loan_returned_on_time_has_no_penalty(): void
    {
        $loan = new Loan([
            'due_date' => today()->subDays(3)->toDateString(),
            'return_date' => today()->subDays(5)->toDateString(),
        ]);

        $this->assertSame(0, $loan->overdue_days);
        $this->assertSame(0.0, $loan->penalty);
    }
}
