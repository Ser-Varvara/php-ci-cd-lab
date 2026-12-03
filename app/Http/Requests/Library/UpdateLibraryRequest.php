<?php

declare(strict_types=1);

namespace App\Http\Requests\Library;

class UpdateLibraryRequest extends StoreLibraryRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'library.manage', [$this->route('entity')]
        ) ?? false;
    }

    protected function prepareForValidation(): void
    {
        //
    }
}
