<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;

class DashboardService
{
    public function getData(?User $user): array
    {
        $stats = [
            ['Книги', Book::count(), 'book'],
            ['Автори', Author::count(), 'people'],
            ['Категорії', Category::count(), 'collection'],
            [
                'Вільні примірники',
                Book::withCount([
                    'copies as available_copies_count' => fn ($query) => $query->where('status', 'available'),
                    'reservations as confirmed_reservations_count' => fn ($query) => $query->where('status', 'confirmed'),
                ])->get()->sum('free_copies_count'),
                'journal-check',
            ],
        ];

        if ($user) {
            $loans = Loan::query();
            $reservations = Reservation::query();

            if ($user->role === 'reader') {
                $loans->where('user_id', $user->id);
                $reservations->where('user_id', $user->id);
            }

            $stats[] = [
                $user->role === 'reader'
                    ? 'Мої активні видачі'
                    : 'Активні видачі',
                (clone $loans)->whereNull('return_date')->count(),
                'arrow-left-right',
            ];

            $stats[] = [
                'Прострочені видачі',
                (clone $loans)->whereNull('return_date')
                    ->whereDate('due_date', '<', today())->count(),
                'clock-history',
            ];

            $stats[] = [
                'Активні бронювання',
                $reservations->whereIn(
                    'status', ['pending', 'confirmed']
                )->count(),
                'bookmark-star',
            ];
        }

        return [
            'stats' => $stats,
            'latestBooks' => Book::with(['category', 'authors'])
                ->latest('id')->limit(5)->get(),
        ];
    }
}
