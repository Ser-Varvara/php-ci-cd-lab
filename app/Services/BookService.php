<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendBookCreatedNotificationJob;
use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BookService
{
    public function getBooks(?int $categoryId = null): Collection
    {
        return Book::with(['category', 'authors'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->get();
    }

    public function getPaginatedList(
        ?int $categoryId = null,
        int $perPage = 5,
        ?string $title = null,
        ?int $authorId = null,
        ?int $year = null
    ): LengthAwarePaginator {
        return Book::with(['category', 'authors'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($title, fn ($query) => $query->where('title', 'like', '%'.$title.'%'))
            ->when($authorId, fn ($query) => $query->whereHas('authors', fn ($q) => $q->where('authors.id', $authorId)))
            ->when($year, fn ($query) => $query->where('year', $year))
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function createBook(array $data): Book
    {
        $book = DB::transaction(function () use ($data): Book {
            $authors = $data['authors'] ?? [];
            unset($data['authors']);

            $book = Book::create($data);
            $book->authors()->sync($authors);

            return $book->load(['category', 'authors']);
        });

        SendBookCreatedNotificationJob::dispatch($book->id)->afterCommit();

        return $book;
    }

    public function updateBook(Book $book, array $data): Book
    {
        return DB::transaction(function () use ($book, $data): Book {
            $authors = $data['authors'] ?? [];
            unset($data['authors']);

            $book->update($data);
            $book->authors()->sync($authors);

            return $book->load(['category', 'authors']);
        });
    }

    public function deleteBook(Book $book): bool
    {
        if ($book->copies()->exists() ||
            $book->reservations()->exists()) {
            return false;
        }

        return DB::transaction(function () use ($book): bool {
            $book->authors()->detach();

            return (bool) $book->delete();
        });
    }

    public function calculatePenalty(int $days, float $rate): float
    {
        if ($days < 0 || $rate < 0) {
            throw new \InvalidArgumentException(
                'Кількість днів і ставка не можуть бути від’ємними.'
            );
        }

        return round($days * $rate, 2);
    }
}
