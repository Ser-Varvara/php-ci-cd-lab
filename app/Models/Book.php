<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'isbn',
        'year',
        'description',
        'category_id',
        'user_id',
    ];

    public function getFreeCopiesCountAttribute(): int
    {
        $available = $this->attributes['available_copies_count']
            ?? $this->copies()->where('status', 'available')->count();

        $confirmed = $this->attributes['confirmed_reservations_count']
            ?? $this->reservations()->where('status', 'confirmed')->count();

        return max(0, (int) $available - (int) $confirmed);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }

    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
