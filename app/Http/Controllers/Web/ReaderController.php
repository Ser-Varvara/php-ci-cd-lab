<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'reader', 403);

        $loans = $user->loans()
            ->with('bookCopy.book')
            ->latest('id')->get();

        $reservations = $user->reservations()
            ->with('book')
            ->latest('id')->get();

        $activeLoans = $loans->whereNull('return_date');

        $stats = [
            ['Мої книги', $activeLoans->count(), 'book'],
            ['Бронювання', $reservations->whereIn(
                'status', ['pending', 'confirmed']
            )->count(), 'bookmark-star'],
            ['Прострочені', $activeLoans->filter(
                fn ($loan) => $loan->overdue_days > 0
            )->count(), 'clock-history'],
            ['Нараховані штрафи, грн', $loans->sum('penalty'), 'wallet2'],
        ];

        return view('reader.account', compact(
            'user', 'stats', 'loans', 'reservations'
        ));
    }
}
