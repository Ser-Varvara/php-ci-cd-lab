<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\BookService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class BookServiceTest extends TestCase
{
    public function test_calculates_penalty(): void
    {
        $service = new BookService;

        $this->assertSame(25.0, $service->calculatePenalty(5, 5.0));
    }

    public function test_zero_days_has_no_penalty(): void
    {
        $service = new BookService;

        $this->assertSame(0.0, $service->calculatePenalty(0, 5.0));
    }

    public function test_negative_days_throw_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new BookService)->calculatePenalty(-1, 5.0);
    }

    public function test_negative_rate_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new BookService)->calculatePenalty(5, -1.0);
    }
}
