<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreLibraryRequest;
use App\Http\Requests\Library\UpdateLibraryRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use App\Services\LibraryService;
use DomainException;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function __construct(
        private readonly LibraryService $libraryService
    ) {}

    private function checkAccess(string $entity, bool $write = false): void
    {
        $this->authorize(
            $write ? 'library.manage' : 'library.viewAny',
            [$entity]
        );
    }

    private function checkOwner(string $entity, $item): void
    {
        $this->authorize('library.view', [$entity, $item]);
    }

    private function config(string $entity): array
    {
        return match ($entity) {
            'authors' => [
                Author::class, 'Автори', [
                    'first_name' => 'Ім’я',
                    'last_name' => 'Прізвище',
                    'biography' => 'Біографія',
                    'birth_date' => 'Дата народження',
                ],
            ],
            'categories' => [
                Category::class, 'Категорії', [
                    'name' => 'Назва',
                    'description' => 'Опис',
                ],
            ],
            'book-copies' => [
                BookCopy::class, 'Примірники', [
                    'book_id' => 'Книга',
                    'inventory_number' => 'Інвентарний номер',
                    'status' => 'Статус',
                    'location' => 'Розташування',
                ],
            ],
            'users' => [
                User::class, 'Користувачі', [
                    'name' => 'Ім’я',
                    'email' => 'Email',
                    'role' => 'Роль',
                    'password' => 'Пароль',
                ],
            ],
            'loans' => [
                Loan::class, 'Видачі', [
                    'user_id' => 'Користувач',
                    'book_copy_id' => 'Примірник',
                    'loan_date' => 'Дата видачі',
                    'due_date' => 'Термін повернення',
                    'return_date' => 'Дата повернення',
                ],
            ],
            'reservations' => [
                Reservation::class, 'Бронювання', [
                    'user_id' => 'Користувач',
                    'book_id' => 'Книга',
                    'reservation_date' => 'Дата бронювання',
                    'status' => 'Статус',
                ],
            ],
            default => abort(404),
        };
    }

    private function options(string $entity): array
    {
        return [
            'book_id' => Book::pluck('title', 'id'),
            'user_id' => match (auth()->user()?->role) {
                'admin', 'librarian' => User::pluck('name', 'id'),
                'reader' => User::whereKey(auth()->id())->pluck('name', 'id'),
                default => collect(),
            },
            'book_copy_id' => BookCopy::with('book')->get()->mapWithKeys(
                fn ($copy) => [
                    $copy->id => $copy->book?->title.' · '.$copy->inventory_number,
                ]
            ),
            'role' => [
                'reader' => 'Читач',
                'librarian' => 'Бібліотекар',
                'admin' => 'Адміністратор',
            ],
            'status' => $entity === 'book-copies'
                ? [
                    'available' => 'Доступний',
                    'borrowed' => 'Виданий',
                    'lost' => 'Втрачений',
                ]
                : [
                    'pending' => 'Очікує',
                    'confirmed' => 'Підтверджено',
                    'cancelled' => 'Скасовано',
                    'completed' => 'Завершено',
                ],
        ];
    }

    public function index(Request $request)
    {
        $entity = $request->route('entity');

        $this->checkAccess($entity);
        [$model, $title, $fields] = $this->config($entity);

        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:30',
            'role' => 'nullable|in:admin,librarian,reader',
        ]);

        $query = $this->libraryService->filter(
            $this->libraryService->query($entity, auth()->user()),
            $entity,
            $filters
        );

        $items = $query->orderBy('id')
            ->paginate(5)
            ->withPath('/'.$entity)
            ->withQueryString();

        $options = $this->options($entity);

        return view('library.index', compact(
            'entity', 'title', 'fields', 'items', 'options'
        ));
    }

    public function show(Request $request)
    {
        $entity = $request->route('entity');

        $this->checkAccess($entity);
        [$model, $title, $fields] = $this->config($entity);

        $item = $request->route('libraryRecord');
        $this->checkOwner($entity, $item);
        $options = $this->options($entity);

        $books = null;

        if (in_array($entity, ['categories', 'authors'], true)) {
            $books = $item->books()
                ->with('authors')
                ->orderBy('id')
                ->paginate(5)
                ->withPath('/'.$entity.'/'.$item->id)
                ->withQueryString();
        }

        return view('library.show', compact(
            'entity', 'title', 'fields', 'item', 'options', 'books'
        ));
    }

    public function create(Request $request)
    {
        $entity = $request->route('entity');

        $this->authorize('library.create', [$entity]);
        [$model, $title, $fields] = $this->config($entity);

        $item = new $model;
        $options = $this->options($entity);

        if ($entity === 'loans') {
            $options['book_copy_id'] = BookCopy::with('book')
                ->where('status', 'available')
                ->whereDoesntHave('loans', fn ($query) => $query->whereNull('return_date')
                )
                ->get()
                ->mapWithKeys(fn ($copy) => [
                    $copy->id => $copy->book?->title.' · '.$copy->inventory_number,
                ]);
        }

        return view('library.create', compact(
            'entity', 'title', 'fields', 'item', 'options'
        ));
    }

    public function store(StoreLibraryRequest $request)
    {
        $entity = $request->route('entity');

        $this->authorize('library.create', [$entity]);

        try {
            $this->libraryService->create(
                $entity, $request->validated(), $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect('/'.$entity)
            ->with('success', 'Запис успішно додано!');
    }

    public function edit(Request $request)
    {
        $entity = $request->route('entity');

        $this->checkAccess($entity, true);
        [$model, $title, $fields] = $this->config($entity);

        $item = $request->route('libraryRecord');
        $options = $this->options($entity);

        return view('library.edit', compact(
            'entity', 'title', 'fields', 'item', 'options'
        ));
    }

    public function update(UpdateLibraryRequest $request)
    {
        $entity = $request->route('entity');

        $this->checkAccess($entity, true);
        [$model] = $this->config($entity);

        $item = $request->route('libraryRecord');

        try {
            $this->libraryService->update(
                $entity, $item, $request->validated()
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect('/'.$entity)
            ->with('success', 'Запис успішно оновлено!');
    }

    public function requestReturn(Request $request, Loan $loan)
    {
        abort_unless($request->user()->role === 'reader', 403);

        $this->authorize('library.view', ['loans', $loan]);

        try {
            $this->libraryService->requestReturn(
                $loan,
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Запит на повернення надіслано бібліотекарю!'
        );
    }

    public function returnLoan(Loan $loan)
    {
        $this->authorize('library.manage', ['loans']);

        try {
            $this->libraryService->returnLoan($loan);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Книгу успішно повернено!');
    }

    public function destroy(Request $request)
    {
        $entity = $request->route('entity');

        $this->checkAccess($entity, true);
        [$model] = $this->config($entity);

        $item = $request->route('libraryRecord');

        if (! $this->libraryService->delete($entity, $item)) {
            return redirect('/'.$entity)
                ->with('error', 'Неможливо видалити запис!');
        }

        return redirect('/'.$entity)
            ->with('success', 'Запис успішно видалено!');
    }
}
