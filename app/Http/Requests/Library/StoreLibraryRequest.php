<?php

declare(strict_types=1);

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLibraryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'library.create', [$this->route('entity')]
        ) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->route('entity') === 'reservations'
            && $this->user()?->role === 'reader') {
            $this->merge([
                'user_id' => $this->user()->id,
                'reservation_date' => now()->toDateString(),
                'status' => 'pending',
            ]);
        }
    }

    public function rules(): array
    {
        $entity = $this->route('entity');
        $id = $this->route('libraryRecord')?->getKey();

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
                'status' => 'required|in:pending,confirmed,cancelled,completed',
            ],
        };
    }
}
