<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'isbn' => $this->isbn,
            'year' => $this->year,
            'description' => $this->description,
            'owner_id' => $this->user_id,
            'free_copies_count' => $this->free_copies_count,

            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),

            'authors' => $this->whenLoaded('authors', fn () => $this->authors->map(fn ($author) => [
                'id' => $author->id,
                'first_name' => $author->first_name,
                'last_name' => $author->last_name,
            ])
            ),

            'copies' => $this->whenLoaded('copies', fn () => $this->copies->map(fn ($copy) => [
                'id' => $copy->id,
                'inventory_number' => $copy->inventory_number,
                'status' => $copy->status,
                'location' => $copy->location,
            ])
            ),

            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
