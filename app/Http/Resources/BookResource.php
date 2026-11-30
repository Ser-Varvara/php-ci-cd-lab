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
            'category' => $this->whenLoaded('category'),
            'authors' => $this->whenLoaded('authors'),
            'copies' => $this->whenLoaded('copies'),
        ];
    }
}
