<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $books = Book::with(['category', 'authors'])->get();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $books,
            ], 200);
        }

        return view('books.index', compact('books'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'unique:books,isbn'],
            'publicationYear' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $validated['year'] = $validated['publicationYear'];
        unset($validated['publicationYear']);

        $book = Book::create($validated);

        return response()->json([
            'status' => 'created',
            'data' => $book,
        ], 201);
    }

    public function show(Request $request, Book $book): View|JsonResponse
    {
        $book->load(['category', 'authors']);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $book,
            ], 200);
        }

        $book->load('copies');

        return view('books.show', compact('book'));
    }

    public function create(): View
    {
        $categories = Category::all();
        $authors = Author::all();
        $book = new Book;

        return view('books.create', compact(
            'book', 'categories', 'authors'
        ));
    }

    public function storeForm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'unique:books,isbn'],
            'year' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'authors' => ['required', 'array'],
            'authors.*' => ['exists:authors,id'],
        ]);

        $authors = $validated['authors'];
        unset($validated['authors']);

        $book = Book::create($validated);
        $book->authors()->sync($authors);

        return redirect()->route('books.index')
            ->with('success', 'Книгу успішно додано!');
    }

    public function edit(Book $book): View
    {
        $categories = Category::all();
        $authors = Author::all();

        return view('books.edit', compact(
            'book', 'categories', 'authors'
        ));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', Rule::unique('books')->ignore($book->id)],
            'year' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'authors' => ['required', 'array'],
            'authors.*' => ['exists:authors,id'],
        ]);

        $authors = $validated['authors'];
        unset($validated['authors']);

        $book->update($validated);
        $book->authors()->sync($authors);

        return redirect()->route('books.index')
            ->with('success', 'Книгу успішно оновлено!');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->copies()->exists() || $book->reservations()->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Неможливо видалити книгу зі зв’язаними записами!');
        }

        $book->authors()->detach();
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Книгу успішно видалено!');
    }
}
