<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class BookApiController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

    #[OA\Get(
        path: '/books',
        summary: 'Переглянути список',
        tags: ['Books'],
        responses: [new OA\Response(response: 200, description: 'Успішна операція')]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Book::class);

        return BookResource::collection(
            $this->bookService->getPaginatedList()
        );
    }

    #[OA\Get(
        path: '/books/{id}',
        summary: 'Переглянути запис',
        tags: ['Books'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    public function show(Book $book): BookResource
    {
        $this->authorize('view', $book);

        return new BookResource(
            $book->load(['category', 'authors', 'copies'])
        );
    }

    #[OA\Post(
        path: '/books',
        summary: 'Створити запис',
        tags: ['Books'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['title', 'isbn', 'year', 'description', 'category_id', 'authors'], properties: [new OA\Property(property: 'title', type: 'string', example: 'Тестова книга Swagger'), new OA\Property(property: 'isbn', type: 'string', example: 'LAB8-SWAGGER-001'), new OA\Property(property: 'year', type: 'integer', example: 2026), new OA\Property(property: 'description', type: 'string', example: 'Опис книги'), new OA\Property(property: 'category_id', type: 'integer', example: 1), new OA\Property(property: 'authors', type: 'array', items: new OA\Items(type: 'integer'))])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації')]
    )]
    public function store(Request $request)
    {
        $this->authorize('create', Book::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'year' => 'required|integer|min:1',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'authors' => 'required|array',
            'authors.*' => 'exists:authors,id',
        ]);

        $validated['user_id'] = $request->user()->id;

        $book = $this->bookService->createBook($validated);

        return (new BookResource($book))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Put(
        path: '/books/{id}',
        summary: 'Оновити запис',
        tags: ['Books'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['title', 'isbn', 'year', 'description', 'category_id', 'authors'], properties: [new OA\Property(property: 'title', type: 'string', example: 'Тестова книга Swagger'), new OA\Property(property: 'isbn', type: 'string', example: 'LAB8-SWAGGER-001'), new OA\Property(property: 'year', type: 'integer', example: 2026), new OA\Property(property: 'description', type: 'string', example: 'Опис книги'), new OA\Property(property: 'category_id', type: 'integer', example: 1), new OA\Property(property: 'authors', type: 'array', items: new OA\Items(type: 'integer'))])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    public function update(Request $request, Book $book)
    {
        $this->authorize('update', $book);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => [
                'required',
                'string',
                Rule::unique('books')->ignore($book->id),
            ],
            'year' => 'required|integer|min:1',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'authors' => 'required|array',
            'authors.*' => 'exists:authors,id',
        ]);

        $book = $this->bookService->updateBook($book, $validated);

        return new BookResource($book);
    }

    #[OA\Delete(
        path: '/books/{id}',
        summary: 'Видалити запис',
        tags: ['Books'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        if (! $this->bookService->deleteBook($book)) {
            return response()->json([
                'message' => 'Книга має пов’язані записи.',
            ], 409);
        }

        return response()->json([
            'message' => 'Книгу успішно видалено.',
        ]);
    }
}
