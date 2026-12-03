<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreLibraryRequest;
use App\Http\Requests\Library\UpdateLibraryRequest;
use App\Http\Resources\LibraryResource;
use App\Services\LibraryService;
use DomainException;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class LibraryApiController extends Controller
{
    public function __construct(
        private readonly LibraryService $libraryService
    ) {}

    private function model(string $entity): string
    {
        return $this->libraryService->model($entity);
    }

    private function query(string $entity)
    {
        $this->authorize('library.viewAny', [$entity]);

        return $this->libraryService->query(
            $entity, auth()->user()
        );
    }

    #[OA\Get(
        path: '/authors',
        summary: 'Переглянути список',
        tags: ['Authors'],
        responses: [new OA\Response(response: 200, description: 'Успішна операція')]
    )]
    #[OA\Get(
        path: '/categories',
        summary: 'Переглянути список',
        tags: ['Categories'],
        responses: [new OA\Response(response: 200, description: 'Успішна операція')]
    )]
    #[OA\Get(
        path: '/book-copies',
        summary: 'Переглянути список',
        tags: ['BookCopies'],
        security: [['bearerAuth' => []]],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав')]
    )]
    #[OA\Get(
        path: '/users',
        summary: 'Переглянути список',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав')]
    )]
    #[OA\Get(
        path: '/loans',
        summary: 'Переглянути список',
        tags: ['Loans'],
        security: [['bearerAuth' => []]],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав')]
    )]
    #[OA\Get(
        path: '/reservations',
        summary: 'Переглянути список',
        tags: ['Reservations'],
        security: [['bearerAuth' => []]],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав')]
    )]
    public function index(Request $request)
    {
        $entity = $request->route('entity');

        return LibraryResource::collection(
            $this->query($entity)->orderBy('id')->paginate(5)
        );
    }

    #[OA\Get(
        path: '/authors/{id}',
        summary: 'Переглянути запис',
        tags: ['Authors'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Get(
        path: '/categories/{id}',
        summary: 'Переглянути запис',
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Get(
        path: '/book-copies/{id}',
        summary: 'Переглянути запис',
        tags: ['BookCopies'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Get(
        path: '/users/{id}',
        summary: 'Переглянути запис',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Get(
        path: '/loans/{id}',
        summary: 'Переглянути запис',
        tags: ['Loans'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Get(
        path: '/reservations/{id}',
        summary: 'Переглянути запис',
        tags: ['Reservations'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    public function show(Request $request)
    {
        $entity = $request->route('entity');

        return new LibraryResource(
            $this->query($entity)->findOrFail($request->route('libraryRecord')->getKey())
        );
    }

    #[OA\Post(
        path: '/authors',
        summary: 'Створити запис',
        tags: ['Authors'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['first_name', 'last_name'], properties: [new OA\Property(property: 'first_name', type: 'string', example: 'Іван'), new OA\Property(property: 'last_name', type: 'string', example: 'Франко'), new OA\Property(property: 'biography', type: 'string', example: 'Український письменник'), new OA\Property(property: 'birth_date', type: 'string', example: '1856-08-27')])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації')]
    )]
    #[OA\Post(
        path: '/categories',
        summary: 'Створити запис',
        tags: ['Categories'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['name'], properties: [new OA\Property(property: 'name', type: 'string', example: 'Художня література'), new OA\Property(property: 'description', type: 'string', example: 'Опис категорії')])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації')]
    )]
    #[OA\Post(
        path: '/book-copies',
        summary: 'Створити запис',
        tags: ['BookCopies'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['book_id', 'inventory_number', 'status', 'location'], properties: [new OA\Property(property: 'book_id', type: 'integer', example: 1), new OA\Property(property: 'inventory_number', type: 'string', example: 'SW-001'), new OA\Property(property: 'status', type: 'string', example: 'available'), new OA\Property(property: 'location', type: 'string', example: 'Полиця 1')])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації')]
    )]
    #[OA\Post(
        path: '/users',
        summary: 'Створити запис',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['name', 'email', 'role', 'password'], properties: [new OA\Property(property: 'name', type: 'string', example: 'Test User'), new OA\Property(property: 'email', type: 'string', example: 'test-swagger@example.com'), new OA\Property(property: 'role', type: 'string', example: 'reader'), new OA\Property(property: 'password', type: 'string', example: 'password123')])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації')]
    )]
    #[OA\Post(
        path: '/loans',
        summary: 'Створити запис',
        tags: ['Loans'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['user_id', 'book_copy_id', 'loan_date', 'due_date'], properties: [new OA\Property(property: 'user_id', type: 'integer', example: 1), new OA\Property(property: 'book_copy_id', type: 'integer', example: 1), new OA\Property(property: 'loan_date', type: 'string', example: '2026-12-02'), new OA\Property(property: 'due_date', type: 'string', example: '2026-12-16')])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації')]
    )]
    #[OA\Post(
        path: '/reservations',
        summary: 'Створити запис',
        tags: ['Reservations'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['book_id'], properties: [new OA\Property(property: 'book_id', type: 'integer', example: 1), new OA\Property(property: 'user_id', type: 'integer', example: 1), new OA\Property(property: 'reservation_date', type: 'string', example: '2026-12-02'), new OA\Property(property: 'status', type: 'string', example: 'pending')])),
        responses: [new OA\Response(response: 201, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    public function store(StoreLibraryRequest $request)
    {
        $entity = $request->route('entity');

        $this->authorize('library.create', [$entity]);

        try {
            $item = $this->libraryService->create(
                $entity, $request->validated(), $request->user()
            );
        } catch (DomainException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }

        return (new LibraryResource($item))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Put(
        path: '/authors/{id}',
        summary: 'Оновити запис',
        tags: ['Authors'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['first_name', 'last_name'], properties: [new OA\Property(property: 'first_name', type: 'string', example: 'Іван'), new OA\Property(property: 'last_name', type: 'string', example: 'Франко'), new OA\Property(property: 'biography', type: 'string', example: 'Український письменник'), new OA\Property(property: 'birth_date', type: 'string', example: '1856-08-27')])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Put(
        path: '/categories/{id}',
        summary: 'Оновити запис',
        tags: ['Categories'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['name'], properties: [new OA\Property(property: 'name', type: 'string', example: 'Художня література'), new OA\Property(property: 'description', type: 'string', example: 'Опис категорії')])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Put(
        path: '/book-copies/{id}',
        summary: 'Оновити запис',
        tags: ['BookCopies'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['book_id', 'inventory_number', 'status', 'location'], properties: [new OA\Property(property: 'book_id', type: 'integer', example: 1), new OA\Property(property: 'inventory_number', type: 'string', example: 'SW-001'), new OA\Property(property: 'status', type: 'string', example: 'available'), new OA\Property(property: 'location', type: 'string', example: 'Полиця 1')])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Put(
        path: '/users/{id}',
        summary: 'Оновити запис',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['name', 'email', 'role', 'password'], properties: [new OA\Property(property: 'name', type: 'string', example: 'Test User'), new OA\Property(property: 'email', type: 'string', example: 'test-swagger@example.com'), new OA\Property(property: 'role', type: 'string', example: 'reader'), new OA\Property(property: 'password', type: 'string', example: 'password123')])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Put(
        path: '/loans/{id}',
        summary: 'Оновити запис',
        tags: ['Loans'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['user_id', 'book_copy_id', 'loan_date', 'due_date'], properties: [new OA\Property(property: 'user_id', type: 'integer', example: 1), new OA\Property(property: 'book_copy_id', type: 'integer', example: 1), new OA\Property(property: 'loan_date', type: 'string', example: '2026-12-02'), new OA\Property(property: 'due_date', type: 'string', example: '2026-12-16')])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    #[OA\Put(
        path: '/reservations/{id}',
        summary: 'Оновити запис',
        tags: ['Reservations'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['book_id'], properties: [new OA\Property(property: 'book_id', type: 'integer', example: 1), new OA\Property(property: 'user_id', type: 'integer', example: 1), new OA\Property(property: 'reservation_date', type: 'string', example: '2026-12-02'), new OA\Property(property: 'status', type: 'string', example: 'pending')])),
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 422, description: 'Помилка валідації'), new OA\Response(response: 404, description: 'Запис не знайдено')]
    )]
    public function update(UpdateLibraryRequest $request)
    {
        $entity = $request->route('entity');

        $this->authorize('library.manage', [$entity]);

        $item = $request->route('libraryRecord');

        try {
            return new LibraryResource(
                $this->libraryService->update(
                    $entity, $item, $request->validated()
                )
            );
        } catch (DomainException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    #[OA\Delete(
        path: '/authors/{id}',
        summary: 'Видалити запис',
        tags: ['Authors'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    #[OA\Delete(
        path: '/categories/{id}',
        summary: 'Видалити запис',
        tags: ['Categories'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    #[OA\Delete(
        path: '/book-copies/{id}',
        summary: 'Видалити запис',
        tags: ['BookCopies'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    #[OA\Delete(
        path: '/users/{id}',
        summary: 'Видалити запис',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    #[OA\Delete(
        path: '/loans/{id}',
        summary: 'Видалити запис',
        tags: ['Loans'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    #[OA\Delete(
        path: '/reservations/{id}',
        summary: 'Видалити запис',
        tags: ['Reservations'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Успішна операція'), new OA\Response(response: 401, description: 'Потрібна автентифікація'), new OA\Response(response: 403, description: 'Недостатньо прав'), new OA\Response(response: 404, description: 'Запис не знайдено'), new OA\Response(response: 409, description: 'Конфлікт даних')]
    )]
    public function destroy(Request $request)
    {
        $entity = $request->route('entity');

        $this->authorize('library.manage', [$entity]);

        $item = $request->route('libraryRecord');

        if (! $this->libraryService->delete($entity, $item)) {
            return response()->json([
                'message' => 'Неможливо видалити запис.',
            ], 409);
        }

        return response()->json([
            'message' => 'Запис успішно видалено.',
        ]);
    }
}
