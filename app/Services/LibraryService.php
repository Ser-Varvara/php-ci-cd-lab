<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\LibraryRecordCreatedJob;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class LibraryService
{
    public function model(string $entity): string
    {
        return match ($entity) {
            'authors' => Author::class,
            'categories' => Category::class,
            'book-copies' => BookCopy::class,
            'users' => User::class,
            'loans' => Loan::class,
            'reservations' => Reservation::class,
            default => throw new \InvalidArgumentException('Невідома сутність'),
        };
    }

    public function query(string $entity, ?User $user): Builder
    {
        $model = $this->model($entity);
        $query = $model::query();

        if ($user?->role === 'reader'
            && in_array($entity, ['loans', 'reservations'], true)) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    public function filter(
        Builder $query,
        string $entity,
        array $filters
    ): Builder {
        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? '';
        $role = $filters['role'] ?? '';

        if (in_array($entity, ['authors', 'categories'], true)) {
            $query->withCount('books');
        }

        if ($search !== '') {
            $words = preg_split(
                '/\s+/u',
                mb_strtolower($search),
                -1,
                PREG_SPLIT_NO_EMPTY
            );

            $records = (clone $query)->get();

            if ($entity === 'loans') {
                $records->load(['user', 'bookCopy.book']);
            }

            if ($entity === 'book-copies') {
                $records->load('book');
            }

            if ($entity === 'reservations') {
                $records->load(['user', 'book']);
            }

            $ids = $records->filter(function ($item) use ($entity, $words) {
                $value = match ($entity) {
                    'authors' => $item->first_name.' '.$item->last_name,
                    'categories' => $item->name,
                    'users' => $item->name.' '.$item->email,
                    'book-copies' => $item->inventory_number.' '.
                        $item->book?->title.' '.$item->location,
                    'loans' => $item->user?->name.' '.
                        $item->bookCopy?->book?->title.' '.
                        $item->bookCopy?->inventory_number,
                    'reservations' => $item->user?->name.' '.
                        $item->book?->title,
                };

                $value = mb_strtolower($value);

                foreach ($words as $word) {
                    if (! str_contains($value, $word)) {
                        return false;
                    }
                }

                return true;
            })->modelKeys();

            $query->whereKey($ids);
        }

        if ($entity === 'users' && $role !== '') {
            $query->where('role', $role);
        }

        if (in_array($entity, ['book-copies', 'reservations'], true)
            && $status !== '') {
            $query->where('status', $status);
        }

        if ($entity === 'loans') {
            match ($status) {
                'active' => $query->whereNull('return_date')
                    ->whereDate('due_date', '>=', today()),
                'overdue' => $query->whereNull('return_date')
                    ->whereDate('due_date', '<', today()),
                'returned' => $query->whereNotNull('return_date'),
                default => null,
            };
        }

        return $query;
    }

    public function create(string $entity, array $data, User $user): Model
    {
        $model = $this->model($entity);

        $item = DB::transaction(function () use ($entity, $data, $user, $model): Model {
            if ($entity === 'book-copies'
                && ($data['status'] ?? null) === 'borrowed') {
                throw new DomainException(
                    'Для видачі примірника створіть запис у розділі видач!'
                );
            }

            if ($entity === 'reservations') {
                if ($user->role === 'reader') {
                    $data['user_id'] = $user->id;
                }

                $data['status'] = 'pending';

                $book = Book::lockForUpdate()
                    ->findOrFail($data['book_id']);

                $available = $book->copies()
                    ->where('status', 'available')->count();

                $confirmed = $book->reservations()
                    ->where('status', 'confirmed')->count();

                if ($available <= $confirmed) {
                    throw new DomainException(
                        'Немає вільних примірників!'
                    );
                }

                if (Reservation::where('user_id', $data['user_id'])
                    ->where('book_id', $book->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->exists()) {
                    throw new DomainException(
                        'Книга вже заброньована!'
                    );
                }
            }

            if ($entity === 'loans') {
                $copy = BookCopy::lockForUpdate()
                    ->findOrFail($data['book_copy_id']);

                if (empty($data['return_date'])) {
                    if ($copy->status !== 'available'
                        || $copy->loans()->whereNull('return_date')->exists()) {
                        throw new DomainException(
                            'Цей примірник уже недоступний!'
                        );
                    }

                    $book = Book::lockForUpdate()
                        ->findOrFail($copy->book_id);

                    $available = $book->copies()
                        ->where('status', 'available')->count();

                    $confirmed = $book->reservations()
                        ->where('status', 'confirmed')->count();

                    if ($available <= $confirmed) {
                        throw new DomainException(
                            'Вільні примірники зарезервовано!'
                        );
                    }

                    $copy->update(['status' => 'borrowed']);
                }
            }

            return $model::create($data);
        });

        LibraryRecordCreatedJob::dispatch($entity, $item->id)->afterCommit();

        return $item;
    }

    public function update(string $entity, Model $item, array $data): Model
    {
        return DB::transaction(function () use ($entity, $item, $data): Model {
            if ($entity === 'book-copies') {
                $item = BookCopy::lockForUpdate()->findOrFail($item->id);

                $newStatus = $data['status'] ?? $item->status;
                $newBookId = $data['book_id'] ?? $item->book_id;

                if ((int) $newBookId !== (int) $item->book_id) {
                    throw new DomainException(
                        'Не можна змінювати книгу існуючого примірника!'
                    );
                }

                if ($newStatus !== $item->status) {
                    if ($item->loans()->whereNull('return_date')->exists()
                        || $newStatus === 'borrowed') {
                        throw new DomainException(
                            'Статус виданого примірника змінюється через розділ видач!'
                        );
                    }

                    if ($item->status === 'available'
                        && $item->book->free_copies_count === 0) {
                        throw new DomainException(
                            'Примірник зарезервовано!'
                        );
                    }
                }
            }

            if ($entity === 'reservations') {
                foreach (['status', 'user_id', 'book_id'] as $field) {
                    if (array_key_exists($field, $data)
                        && (string) $data[$field] !== (string) $item->$field) {
                        throw new DomainException(
                            'Використовуйте спеціальні кнопки управління бронюванням!'
                        );
                    }
                }
            }

            if ($entity === 'users' && empty($data['password'])) {
                unset($data['password']);
            }

            if ($entity === 'loans') {
                $oldCopyId = $item->book_copy_id;
                $newCopyId = $data['book_copy_id'] ?? $oldCopyId;

                $copy = BookCopy::lockForUpdate()
                    ->findOrFail($newCopyId);

                if ((int) $newCopyId !== (int) $oldCopyId) {
                    throw new DomainException(
                        'Не можна змінювати примірник існуючої видачі.'
                    );
                }

                if (empty($data['return_date'])) {
                    $otherLoan = $copy->loans()
                        ->where('id', '!=', $item->id)
                        ->whereNull('return_date')
                        ->exists();

                    if ($otherLoan || ! in_array(
                        $copy->status, ['available', 'borrowed'], true
                    )) {
                        throw new DomainException(
                            'Цей примірник уже недоступний!'
                        );
                    }
                }

                $item->update($data);

                $hasActiveLoan = $copy->loans()
                    ->whereNull('return_date')->exists();

                if (in_array(
                    $copy->status, ['available', 'borrowed'], true
                )) {
                    $copy->update([
                        'status' => $hasActiveLoan
                            ? 'borrowed'
                            : 'available',
                    ]);
                }

                return $item;
            }

            $item->update($data);

            return $item;
        });
    }

    public function confirmReservation(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation): void {
            $reservation = Reservation::lockForUpdate()
                ->findOrFail($reservation->id);

            if ($reservation->status !== 'pending') {
                throw new DomainException('Бронювання вже оброблено!');
            }

            $book = Book::lockForUpdate()->findOrFail($reservation->book_id);

            $available = $book->copies()
                ->where('status', 'available')->count();

            $confirmed = $book->reservations()
                ->where('status', 'confirmed')->count();

            if ($available <= $confirmed) {
                throw new DomainException('Немає вільних примірників!');
            }

            $reservation->update(['status' => 'confirmed']);
        });
    }

    public function cancelReservation(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation): void {
            $reservation = Reservation::lockForUpdate()
                ->findOrFail($reservation->id);

            if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
                throw new DomainException('Бронювання вже завершено!');
            }

            $reservation->update(['status' => 'cancelled']);
        });
    }

    public function fulfillReservation(
        Reservation $reservation,
        User $librarian
    ): void {
        DB::transaction(function () use ($reservation, $librarian): void {
            $reservation = Reservation::lockForUpdate()
                ->findOrFail($reservation->id);

            if ($reservation->status !== 'confirmed') {
                throw new DomainException('Спочатку підтвердьте бронювання!');
            }

            $copy = BookCopy::where('book_id', $reservation->book_id)
                ->where('status', 'available')
                ->whereDoesntHave('loans', fn ($query) => $query->whereNull('return_date')
                )
                ->lockForUpdate()->first();

            if (! $copy) {
                throw new DomainException('Немає доступних примірників!');
            }

            $reservation->update(['status' => 'completed']);

            $this->create('loans', [
                'user_id' => $reservation->user_id,
                'book_copy_id' => $copy->id,
                'loan_date' => today()->toDateString(),
                'due_date' => today()->addDays(14)->toDateString(),
                'return_date' => null,
            ], $librarian);
        });
    }

    public function requestReturn(Loan $loan, User $user): void
    {
        DB::transaction(function () use ($loan, $user): void {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($user->role !== 'reader' || $loan->user_id !== $user->id) {
                throw new DomainException('Недостатньо прав!');
            }

            if ($loan->return_date !== null) {
                throw new DomainException('Книгу вже повернено!');
            }

            if ($loan->return_requested_at !== null) {
                throw new DomainException('Запит уже надіслано!');
            }

            $loan->update([
                'return_requested_at' => now(),
            ]);
        });
    }

    public function returnLoan(Loan $loan): void
    {
        DB::transaction(function () use ($loan): void {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->return_date !== null) {
                throw new DomainException('Книгу вже повернено!');
            }

            if (today()->lt(Carbon::parse($loan->loan_date)->startOfDay())) {
                throw new DomainException('Некоректна дата повернення!');
            }

            $this->update('loans', $loan, [
                'return_date' => today()->toDateString(),
            ]);
        });
    }

    public function delete(string $entity, Model $item): bool
    {
        try {
            return DB::transaction(function () use ($entity, $item): bool {
                if ($entity === 'book-copies') {
                    $item = BookCopy::lockForUpdate()->findOrFail($item->id);

                    if ($item->status === 'available'
                        && $item->book->free_copies_count === 0) {
                        return false;
                    }
                }

                if (
                    ($entity === 'categories' && $item->books()->exists()) ||
                    ($entity === 'authors' && $item->books()->exists()) ||
                    ($entity === 'book-copies' && $item->loans()->exists()) ||
                    ($entity === 'users' && (
                        $item->loans()->exists() ||
                        $item->reservations()->exists()
                    ))
                ) {
                    return false;
                }

                if ($entity === 'loans') {
                    $copy = BookCopy::lockForUpdate()
                        ->findOrFail($item->book_copy_id);

                    $deleted = (bool) $item->delete();

                    if ($deleted && $copy->status === 'borrowed'
                        && ! $copy->loans()->whereNull('return_date')->exists()) {
                        $copy->update(['status' => 'available']);
                    }

                    return $deleted;
                }

                return (bool) $item->delete();
            });
        } catch (QueryException $e) {
            return false;
        }
    }
}
