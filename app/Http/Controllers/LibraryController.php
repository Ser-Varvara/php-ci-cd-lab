<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LibraryController extends Controller
{
    private function config(string $entity): array
    {
        return match ($entity) {
            'authors' => [
                Author::class, 'Автори', [
                    'first_name' => 'Ім’я',
                    'last_name' => 'Прізвище',
                    'biography' => 'Біографія',
                    'birth_date' => 'Дата народження',
                ],
            ],
            'categories' => [
                Category::class, 'Категорії', [
                    'name' => 'Назва',
                    'description' => 'Опис',
                ],
            ],
            'book-copies' => [
                BookCopy::class, 'Примірники', [
                    'book_id' => 'Книга',
                    'inventory_number' => 'Інвентарний номер',
                    'status' => 'Статус',
                    'location' => 'Розташування',
                ],
            ],
            'users' => [
                User::class, 'Користувачі', [
                    'name' => 'Ім’я',
                    'email' => 'Email',
                    'role' => 'Роль',
                    'password' => 'Пароль',
                ],
            ],
            'loans' => [
                Loan::class, 'Видачі', [
                    'user_id' => 'Користувач',
                    'book_copy_id' => 'Примірник',
                    'loan_date' => 'Дата видачі',
                    'due_date' => 'Термін повернення',
                    'return_date' => 'Дата повернення',
                ],
            ],
            'reservations' => [
                Reservation::class, 'Бронювання', [
                    'user_id' => 'Користувач',
                    'book_id' => 'Книга',
                    'reservation_date' => 'Дата бронювання',
                    'status' => 'Статус',
                ],
            ],
            default => abort(404),
        };
    }

    private function options(string $entity): array
    {
        return [
            'book_id' => Book::pluck('title', 'id'),
            'user_id' => User::pluck('name', 'id'),
            'book_copy_id' => BookCopy::pluck('inventory_number', 'id'),
            'role' => [
                'reader' => 'Читач',
                'librarian' => 'Бібліотекар',
                'admin' => 'Адміністратор',
            ],
            'status' => $entity === 'book-copies'
                ? [
                    'available' => 'Доступний',
                    'borrowed' => 'Виданий',
                    'lost' => 'Втрачений',
                ]
                : [
                    'pending' => 'Очікує',
                    'confirmed' => 'Підтверджено',
                    'cancelled' => 'Скасовано',
                ],
        ];
    }

    private function rules(string $entity, $id = null): array
    {
        return match ($entity) {
            'authors' => [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'biography' => 'nullable|string',
                'birth_date' => 'nullable|date',
            ],
            'categories' => [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ],
            'book-copies' => [
                'book_id' => 'required|exists:books,id',
                'inventory_number' => [
                    'required', 'string', 'max:255',
                    Rule::unique('book_copies')->ignore($id),
                ],
                'status' => 'required|in:available,borrowed,lost',
                'location' => 'required|string|max:255',
            ],
            'users' => [
                'name' => 'required|string|max:255',
                'email' => [
                    'required', 'email', 'max:255',
                    Rule::unique('users')->ignore($id),
                ],
                'role' => 'required|in:reader,librarian,admin',
                'password' => $id
                    ? 'nullable|string|min:8'
                    : 'required|string|min:8',
            ],
            'loans' => [
                'user_id' => 'required|exists:users,id',
                'book_copy_id' => 'required|exists:book_copies,id',
                'loan_date' => 'required|date',
                'due_date' => 'required|date|after_or_equal:loan_date',
                'return_date' => 'nullable|date|after_or_equal:loan_date',
            ],
            'reservations' => [
                'user_id' => 'required|exists:users,id',
                'book_id' => 'required|exists:books,id',
                'reservation_date' => 'required|date',
                'status' => 'required|in:pending,confirmed,cancelled',
            ],
        };
    }

    public function index(string $entity)
    {
        [$model, $title, $fields] = $this->config($entity);

        $items = $model::all();
        $options = $this->options($entity);

        return view('library.index', compact(
            'entity', 'title', 'fields', 'items', 'options'
        ));
    }

    public function show(string $entity, int $id)
    {
        [$model, $title, $fields] = $this->config($entity);

        $item = $model::findOrFail($id);
        $options = $this->options($entity);

        return view('library.show', compact(
            'entity', 'title', 'fields', 'item', 'options'
        ));
    }

    public function create(string $entity)
    {
        [$model, $title, $fields] = $this->config($entity);

        $item = new $model;
        $options = $this->options($entity);

        return view('library.create', compact(
            'entity', 'title', 'fields', 'item', 'options'
        ));
    }

    public function store(Request $request, string $entity)
    {
        [$model] = $this->config($entity);

        $model::create(
            $request->validate($this->rules($entity))
        );

        return redirect('/'.$entity)
            ->with('success', 'Запис успішно додано!');
    }

    public function edit(string $entity, int $id)
    {
        [$model, $title, $fields] = $this->config($entity);

        $item = $model::findOrFail($id);
        $options = $this->options($entity);

        return view('library.edit', compact(
            'entity', 'title', 'fields', 'item', 'options'
        ));
    }

    public function update(Request $request, string $entity, int $id)
    {
        [$model] = $this->config($entity);

        $item = $model::findOrFail($id);
        $data = $request->validate($this->rules($entity, $id));

        if ($entity === 'users' && empty($data['password'])) {
            unset($data['password']);
        }

        $item->update($data);

        return redirect('/'.$entity)
            ->with('success', 'Запис успішно оновлено!');
    }

    public function destroy(string $entity, int $id)
    {
        [$model] = $this->config($entity);

        $item = $model::findOrFail($id);

        if (
            ($entity === 'categories' && $item->books()->exists()) ||
            ($entity === 'authors' && $item->books()->exists()) ||
            ($entity === 'book-copies' && $item->loans()->exists()) ||
            ($entity === 'users' && (
                $item->loans()->exists() ||
                $item->reservations()->exists()
            ))
        ) {
            return redirect('/'.$entity)
                ->with('error', 'Запис має пов’язані дані!');
        }

        try {
            $item->delete();
        } catch (QueryException $e) {
            return redirect('/'.$entity)
                ->with('error', 'Неможливо видалити запис!');
        }

        return redirect('/'.$entity)
            ->with('success', 'Запис успішно видалено!');
    }
}
