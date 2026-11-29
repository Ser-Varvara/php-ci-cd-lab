<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::with(['category', 'authors'])->get();

        return response()->json([
            'status' => 'success',
            'data' => $books,
        ], 200);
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

    public function show(Book $book): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $book->load(['category', 'authors']),
        ], 200);
    }
}
