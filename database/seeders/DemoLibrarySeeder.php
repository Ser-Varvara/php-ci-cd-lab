<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoLibrarySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $librarian = User::firstOrCreate(
                ['email' => 'librarian@example.com'],
                [
                    'name' => 'Бібліотекар',
                    'role' => 'librarian',
                    'password' => 'password123',
                ]
            );

            User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Адміністратор',
                    'role' => 'admin',
                    'password' => 'password123',
                ]
            );

            $reader = User::firstOrCreate(
                ['email' => 'reader@example.com'],
                [
                    'name' => 'Олена Коваль',
                    'role' => 'reader',
                    'password' => 'password123',
                ]
            );

            $data = [
                ['Захар Беркут', 'Іван', 'Франко', 1883,
                    'Історична проза',
                    'Історична повість про боротьбу карпатської громади за свободу.'],

                ['Лісова пісня', 'Леся', 'Українка', 1911,
                    'Українська класика',
                    'Драма-феєрія про кохання, природу та свободу людської душі.'],

                ['Кайдашева сім’я', 'Іван', 'Нечуй-Левицький', 1879,
                    'Українська класика',
                    'Соціально-побутова повість про життя української родини.'],

                ['Тіні забутих предків', 'Михайло', 'Коцюбинський', 1911,
                    'Українська класика',
                    'Історія трагічного кохання на тлі традицій Гуцульщини.'],

                ['Місто', 'Валер’ян', 'Підмогильний', 1928,
                    'Українська класика',
                    'Роман про становлення молодої людини у великому місті.'],

                ['Тигролови', 'Іван', 'Багряний', 1944,
                    'Пригоди',
                    'Пригодницький роман про боротьбу людини за свободу.'],

                ['Маруся Чурай', 'Ліна', 'Костенко', 1979,
                    'Історична проза',
                    'Історичний роман у віршах про долю української піснярки.'],

                ['Кобзар', 'Тарас', 'Шевченко', 1840,
                    'Поезія',
                    'Збірка поетичних творів видатного українського письменника.'],

                ['Енеїда', 'Іван', 'Котляревський', 1798,
                    'Поезія',
                    'Бурлескно-травестійна поема на основі античного сюжету.'],

                ['Земля', 'Ольга', 'Кобилянська', 1902,
                    'Українська класика',
                    'Повість про родинні конфлікти та значення землі в житті селян.'],

                ['1984', 'Джордж', 'Орвелл', 1949,
                    'Антиутопія',
                    'Роман про суспільство тотального контролю та обмеження свободи.'],

                ['Колгосп тварин', 'Джордж', 'Орвелл', 1945,
                    'Антиутопія',
                    'Алегорична повість про владу та переродження революційних ідеалів.'],

                ['451 градус за Фаренгейтом', 'Рей', 'Бредбері', 1953,
                    'Антиутопія',
                    'Роман про світ, у якому заборонено читати книги.'],

                ['Маленький принц', 'Антуан', 'де Сент-Екзюпері', 1943,
                    'Світова класика',
                    'Філософська казка про дружбу, любов та відповідальність.'],

                ['Гордість і упередження', 'Джейн', 'Остін', 1813,
                    'Світова класика',
                    'Роман про стосунки, суспільні стереотипи та кохання.'],

                ['Джейн Ейр', 'Шарлотта', 'Бронте', 1847,
                    'Світова класика',
                    'Історія незалежної жінки, її життєвих випробувань і кохання.'],

                ['Портрет Доріана Грея', 'Оскар', 'Вайлд', 1890,
                    'Світова класика',
                    'Філософський роман про красу, мораль та відповідальність.'],

                ['Гобіт', 'Джон Рональд Руел', 'Толкін', 1937,
                    'Фентезі',
                    'Пригоди гобіта Більбо та його подорож до Самотньої гори.'],

                ['Володар перснів: Братерство персня',
                    'Джон Рональд Руел', 'Толкін', 1954,
                    'Фентезі',
                    'Початок подорожі Братерства для знищення Єдиного Персня.'],

                ['Гаррі Поттер і філософський камінь',
                    'Джоан', 'Ролінґ', 1997,
                    'Фентезі',
                    'Перша історія про юного чарівника та школу Гоґвортс.'],

                ['Острів скарбів', 'Роберт Луїс', 'Стівенсон', 1883,
                    'Пригоди',
                    'Пригодницький роман про пошуки піратських скарбів.'],

                ['Навколо світу за 80 днів', 'Жуль', 'Верн', 1872,
                    'Пригоди',
                    'Історія захопливої подорожі навколо світу.'],

                ['Двадцять тисяч льє під водою', 'Жуль', 'Верн', 1870,
                    'Пригоди',
                    'Мандрівка океанами на підводному човні капітана Немо.'],

                ['Вбивство у Східному експресі', 'Агата', 'Крісті', 1934,
                    'Детективи',
                    'Детективна історія про розслідування загадкового вбивства у потязі.'],

                ['Собака Баскервілів', 'Артур', 'Конан Дойл', 1902,
                    'Детективи',
                    'Розслідування загадкової родинної легенди Шерлоком Голмсом.'],
            ];

            $metadata = json_decode(
                file_get_contents(database_path('seeders/data/library.json')),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $counts = [
                5, 2, 1, 1, 6, 4, 2, 3, 5, 2,
                1, 4, 6, 3, 2, 5, 1, 4, 3, 6,
                2, 1, 5, 3, 4,
            ];

            $books = collect();

            foreach ($data as $index => $row) {
                [$title, $first, $last, $year, $categoryName, $description] = $row;

                $category = Category::firstOrCreate([
                    'name' => $categoryName,
                ]);

                $author = Author::firstOrCreate([
                    'first_name' => $first,
                    'last_name' => $last,
                ]);

                $book = Book::updateOrCreate(
                    ['isbn' => sprintf('290000000%04d', $index + 1)],
                    [
                        'title' => $title,
                        'year' => $year,
                        'description' => $description,
                        'category_id' => $category->id,
                        'user_id' => $librarian->id,
                    ]
                );

                $book->authors()->sync([$author->id]);

                for ($i = 1; $i <= $counts[$index]; $i++) {
                    BookCopy::firstOrCreate(
                        [
                            'inventory_number' => sprintf(
                                'BIB-%03d-%02d', $index + 1, $i
                            ),
                        ],
                        [
                            'book_id' => $book->id,
                            'status' => 'available',
                            'location' => 'Стелаж '.($index % 8 + 1),
                        ]
                    );
                }

                $books->push($book);
            }

            foreach ($metadata['authors'] as $author) {
                Author::where('first_name', $author['first_name'])
                    ->where('last_name', $author['last_name'])
                    ->update([
                        'biography' => $author['biography'],
                        'birth_date' => $author['birth_date'],
                    ]);
            }

            foreach ($metadata['categories'] as $category) {
                Category::where('name', $category['name'])
                    ->update([
                        'description' => $category['description'],
                    ]);
            }

            foreach ($books->take(4) as $index => $book) {
                $copy = $book->copies()->orderBy('id')->firstOrFail();

                Loan::firstOrCreate(
                    [
                        'user_id' => $reader->id,
                        'book_copy_id' => $copy->id,
                    ],
                    [
                        'loan_date' => today()->subDays(14)->toDateString(),
                        'due_date' => today()->addDays(
                            $index < 2 ? -3 : 7
                        )->toDateString(),
                        'return_date' => null,
                    ]
                );

                if ($copy->loans()->whereNull('return_date')->exists()) {
                    $copy->update(['status' => 'borrowed']);
                }
            }

            foreach ($books->slice(5, 3) as $book) {
                Reservation::firstOrCreate(
                    [
                        'user_id' => $reader->id,
                        'book_id' => $book->id,
                    ],
                    [
                        'reservation_date' => today()->toDateString(),
                        'status' => 'pending',
                    ]
                );
            }
        });
    }
}
