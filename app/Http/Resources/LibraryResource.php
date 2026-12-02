<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LibraryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource->only(
            match (class_basename($this->resource)) {
                'Author' => [
                    'id', 'first_name', 'last_name',
                    'biography', 'birth_date',
                ],
                'Category' => [
                    'id', 'name', 'description',
                ],
                'BookCopy' => [
                    'id', 'book_id', 'inventory_number',
                    'status', 'location',
                ],
                'User' => [
                    'id', 'name', 'email', 'role',
                ],
                'Loan' => [
                    'id', 'user_id', 'book_copy_id',
                    'loan_date', 'due_date', 'return_date',
                ],
                'Reservation' => [
                    'id', 'user_id', 'book_id',
                    'reservation_date', 'status',
                ],
                default => ['id'],
            }
        );
    }
}
