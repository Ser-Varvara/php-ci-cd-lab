<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

    public function suggestions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
        ]);

        return response()->json(
            $this->bookService->suggestions($validated['q'] ?? '')
        );
    }

    public function index(Request $request): View|JsonResponse
    {
        $categoryId = $request->filled('category_id')
            ? $request->integer('category_id')
            : null;

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => BookResource::collection(
                    $this->bookService->getBooks($categoryId)
                ),
            ]);
        }

        $books = $this->bookService
            ->getPaginatedList(
                categoryId: $categoryId,
                perPage: $request->query('view', auth()->user()?->role === 'librarian' || auth()->user()?->role === 'admin' ? 'table' : 'grid') === 'table' ? 5 : 12,
                title: $request->input('title'),
                authorId: $request->filled('author_id')
                    ? $request->integer('author_id') : null,
                year: $request->filled('year')
                    ? $request->integer('year') : null
            )
            ->withPath('/books')
            ->withQueryString();

        $categories = Category::all();
        $authors = Author::all();

        return view('books.index', compact(
            'books', 'categories', 'authors'
        ));
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $this->authorize('create', Book::class);
        $validated = $request->validated();

        $validated['user_id'] = auth()->id();

        $book = $this->bookService->createBook($validated);

        return response()->json([
            'status' => 'created',
            'data' => new BookResource($book),
        ], 201);
    }

    public function show(Request $request, Book $book): View|JsonResponse
    {
        $book->load(['category', 'authors', 'copies']);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => new BookResource($book),
            ]);
        }

        return view('books.show', compact('book'));
    }

    public function create(): View
    {
        $this->authorize('create', Book::class);
        $categories = Category::all();
        $authors = Author::all();
        $book = new Book;

        return view('books.create', compact(
            'book', 'categories', 'authors'
        ));
    }

    public function storeForm(StoreBookRequest $request): RedirectResponse
    {
        $this->authorize('create', Book::class);
        $validated = $request->validated();

        $validated['user_id'] = auth()->id();

        $this->bookService->createBook($validated);

        return redirect()->route('books.index')
            ->with('success', 'Книгу успішно додано!');
    }

    public function edit(Book $book): View
    {
        $this->authorize('update', $book);
        $categories = Category::all();
        $authors = Author::all();

        return view('books.edit', compact(
            'book', 'categories', 'authors'
        ));
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);
        $validated = $request->validated();

        $this->bookService->updateBook($book, $validated);

        return redirect()->route('books.index')
            ->with('success', 'Книгу успішно оновлено!');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);
        if (! $this->bookService->deleteBook($book)) {
            return redirect()->route('books.index')
                ->with('error', 'Неможливо видалити книгу зі зв’язаними записами!');
        }

        return redirect()->route('books.index')
            ->with('success', 'Книгу успішно видалено!');
    }
}
