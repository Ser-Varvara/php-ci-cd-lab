<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LibraryPolicy
{
    public function viewAny(?User $user, string $entity): bool
    {
        $role = $user?->role;

        return match ($entity) {
            'authors', 'categories' => true,
            'users' => $role === 'admin',
            'book-copies', 'loans', 'reservations' => in_array($role, ['reader', 'librarian', 'admin'], true),
            default => false,
        };
    }

    public function view(?User $user, string $entity, Model $item): bool
    {
        if (! $this->viewAny($user, $entity)) {
            return false;
        }

        if ($user?->role === 'reader'
            && in_array($entity, ['loans', 'reservations'], true)) {
            return $item->user_id === $user->id;
        }

        return true;
    }

    public function create(User $user, string $entity): bool
    {
        if ($entity === 'reservations' && $user->role === 'reader') {
            return true;
        }

        return $this->manage($user, $entity);
    }

    public function manage(User $user, string $entity): bool
    {
        return match ($entity) {
            'users' => $user->role === 'admin',

            'authors', 'categories', 'book-copies',
            'loans', 'reservations' => $user->role === 'librarian',

            default => false,
        };
    }
}
