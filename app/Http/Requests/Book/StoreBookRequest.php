<?php

declare(strict_types=1);

namespace App\Http\Requests\Book;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Book::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('books.store')) {
            $this->merge([
                'year' => $this->input('publicationYear'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'year' => 'required|integer|min:1',
            'description' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
            'authors' => $this->routeIs('books.store')
                ? 'nullable|array'
                : 'required|array',
            'authors.*' => 'exists:authors,id',
        ];
    }
}
