<?php

namespace App\Models;

use App\Services\BookService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_copy_id',
        'loan_date',
        'due_date',
        'return_date',
        'return_requested_at',
    ];

    public const PENALTY_RATE = 5.0;

    public function getOverdueDaysAttribute(): int
    {
        $dueDate = Carbon::parse($this->due_date)->startOfDay();

        $endDate = $this->return_date
            ? Carbon::parse($this->return_date)->startOfDay()
            : today();

        return max(0, (int) $dueDate->diffInDays($endDate, false));
    }

    public function getPenaltyAttribute(): float
    {
        return app(BookService::class)
            ->calculatePenalty(
                $this->overdue_days,
                self::PENALTY_RATE
            );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookCopy()
    {
        return $this->belongsTo(BookCopy::class);
    }
}
