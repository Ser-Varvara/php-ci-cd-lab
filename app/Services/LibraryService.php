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

    public function create(string $entity, array $data, User $user): Model
    {
        $model = $this->model($entity);

        $item = DB::transaction(function () use ($entity, $data, $user, $model): Model {
            if ($entity === 'reservations' && $user->role === 'reader') {
                $data['user_id'] = $user->id;
                $data['status'] = 'pending';

                $book = Book::findOrFail($data['book_id']);

                if (! $book->copies()->where('status', 'available')->exists()) {
                    throw new DomainException('Немає доступних примірників!');
                }

                if (Reservation::where('user_id', $user->id)
                    ->where('book_id', $book->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->exists()) {
                    throw new DomainException('Книга вже заброньована вами!');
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
            if ($entity === 'users' && empty($data['password'])) {
                unset($data['password']);
            }

            $item->update($data);

            return $item;
        });
    }

    public function delete(string $entity, Model $item): bool
    {
        try {
            return DB::transaction(function () use ($entity, $item): bool {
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

                return (bool) $item->delete();
            });
        } catch (QueryException $e) {
            return false;
        }
    }
}
