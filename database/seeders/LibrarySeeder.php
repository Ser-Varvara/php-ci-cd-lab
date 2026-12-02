<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory(5)->create();
        $authors = Author::factory(10)->create();
        $users = User::factory(10)->create();

        $librarian = User::factory()->create([
            'name' => 'Бібліотекар 1',
            'email' => 'librarian@example.com',
            'role' => 'librarian',
            'password' => 'password123',
        ]);

        User::factory()->create([
            'name' => 'Бібліотекар 2',
            'email' => 'librarian2@example.com',
            'role' => 'librarian',
            'password' => 'password123',
        ]);

        User::factory()->create([
            'name' => 'Адміністратор',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $books = Book::factory(20)->create([
            'category_id' => fn () => $categories->random()->id,
            'user_id' => $librarian->id,
        ]);

        foreach ($books as $book) {
            $book->authors()->attach(
                $authors->random(2)->pluck('id')
            );

            BookCopy::factory(2)->create([
                'book_id' => $book->id,
            ]);
        }

        $copies = BookCopy::whereIn('book_id', $books->pluck('id'))->get();

        foreach ($copies->random(10) as $copy) {
            Loan::factory()->create([
                'user_id' => $users->random()->id,
                'book_copy_id' => $copy->id,
            ]);

            $copy->update(['status' => 'borrowed']);
        }

        Reservation::factory(10)->create([
            'user_id' => fn () => $users->random()->id,
            'book_id' => fn () => $books->random()->id,
        ]);
    }
}
