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
            ->withCount([
                'copies',
                'copies as available_copies_count' => fn ($query) => $query->where('status', 'available'),
                'reservations as confirmed_reservations_count' => fn ($query) => $query->where('status', 'confirmed'),
            ])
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
            ->withCount([
                'copies',
                'copies as available_copies_count' => fn ($query) => $query->where('status', 'available'),
                'reservations as confirmed_reservations_count' => fn ($query) => $query->where('status', 'confirmed'),
            ])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($title, fn ($query) => $this->applyTitleSearch($query, $title))
            ->when($authorId, fn ($query) => $query->whereHas('authors', fn ($q) => $q->where('authors.id', $authorId)))
            ->when($year, fn ($query) => $query->where('year', $year))
            ->orderBy('id')
            ->paginate($perPage);
    }

    private function applyTitleSearch($query, string $title): void
    {
        $words = preg_split('/\\s+/u', trim(mb_strtolower($title)), -1, PREG_SPLIT_NO_EMPTY);

        $ids = Book::query()->select(['id', 'title'])->get()
            ->filter(function (Book $book) use ($words): bool {
                $name = mb_strtolower($book->title);

                foreach ($words as $word) {
                    if (! str_contains($name, $word)) {
                        return false;
                    }
                }

                return true;
            })->pluck('id');

        $query->whereIn('id', $ids);
    }

    public function suggestions(string $title): array
    {
        if (mb_strlen(trim($title)) < 2) {
            return [];
        }

        $query = Book::query()->with('authors')
            ->withCount([
                'copies as available_copies_count' => fn ($q) => $q->where('status', 'available'),
                'reservations as confirmed_reservations_count' => fn ($query) => $query->where('status', 'confirmed'),
            ]);

        $this->applyTitleSearch($query, $title);

        return $query->orderBy('title')->limit(8)->get()
            ->map(fn (Book $book) => [
                'id' => $book->id,
                'title' => $book->title,
                'authors' => $book->authors->map(
                    fn ($author) => $author->first_name.' '.$author->last_name
                )->implode(', '),
                'available' => $book->free_copies_count,
            ])->all();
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
