<?php

declare(strict_types=1);

namespace App\Http\Requests\Book;

use Illuminate\Validation\Rule;

class UpdateBookRequest extends StoreBookRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('book')) ?? false;
    }

    public function rules(): array
    {
        return array_replace(parent::rules(), [
            'isbn' => [
                'required',
                'string',
                Rule::unique('books')->ignore($this->route('book')->id),
            ],
        ]);
    }
}
