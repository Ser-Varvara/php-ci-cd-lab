<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookApiController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return BookResource::collection(
            $this->bookService->getPaginatedList()
        );
    }

    public function show(Book $book): BookResource
    {
        return new BookResource(
            $book->load(['category', 'authors', 'copies'])
        );
    }
}
