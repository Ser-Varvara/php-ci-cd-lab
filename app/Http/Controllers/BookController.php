<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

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

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Book::class);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'unique:books,isbn'],
            'publicationYear' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $validated['year'] = $validated['publicationYear'];
        unset($validated['publicationYear']);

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

    public function storeForm(Request $request): RedirectResponse
    {
        $this->authorize('create', Book::class);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'unique:books,isbn'],
            'year' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'authors' => ['required', 'array'],
            'authors.*' => ['exists:authors,id'],
        ]);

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

    public function update(Request $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', Rule::unique('books')->ignore($book->id)],
            'year' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'authors' => ['required', 'array'],
            'authors.*' => ['exists:authors,id'],
        ]);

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
