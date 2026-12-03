<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\LibraryService;
use DomainException;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function confirm(
        Reservation $reservation,
        LibraryService $service
    ) {
        $this->authorize('library.manage', ['reservations']);

        try {
            $service->confirmReservation($reservation);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Бронювання підтверджено!');
    }

    public function cancel(
        Request $request,
        Reservation $reservation,
        LibraryService $service
    ) {
        $user = $request->user();

        if ($user->role !== 'reader') {
            $this->authorize('library.manage', ['reservations']);
        } else {
            $this->authorize('library.view', [
                'reservations', $reservation,
            ]);
        }

        try {
            $service->cancelReservation($reservation);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Бронювання скасовано!');
    }

    public function fulfill(
        Request $request,
        Reservation $reservation,
        LibraryService $service
    ) {
        $this->authorize('library.manage', ['reservations']);

        try {
            $service->fulfillReservation(
                $reservation,
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Заброньовану книгу видано!');
    }
}
