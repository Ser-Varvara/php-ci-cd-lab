<x-layout title="Огляд бібліотеки">

    <section class="dashboard-hero mb-4">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="small mb-2 opacity-75">
                    ВАША ЦИФРОВА БІБЛІОТЕКА
                </div>

                <h1>Вітаємо в Biblioteca!</h1>

                <p class="mb-3">
                    Управління бібліотечним фондом,
                    видачами та бронюваннями в одному місці.
                </p>

                <a href="{{ route('books.index') }}"
                   class="btn btn-light">
                    <i class="bi bi-book me-1"></i>
                    Переглянути каталог
                </a>
            </div>

            <i class="bi bi-book-half d-none d-md-block"
               style="font-size: 85px; opacity: .25"></i>
        </div>
    </section>

    <h4 class="mb-3">Бібліотека в цифрах</h4>

    <div class="row g-3 mb-4">
        @foreach ($stats as [$label, $number, $icon])
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="stat-icon mb-2">
                            <i class="bi bi-{{ $icon }}"></i>
                        </span>
                        <div class="stat-number">
                            {{ $number }}
                        </div>
                        <div class="text-muted">
                            {{ $label }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h4 class="mb-3">Швидкий доступ</h4>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a class="card h-100 dashboard-module"
               href="{{ route('books.index') }}">
                <div class="card-body">
                    <i class="bi bi-book fs-4"></i>
                    <h5 class="mt-2">Каталог книг</h5>
                    <div class="text-muted">Пошук та перегляд книг</div>
                </div>
            </a>
        </div>

        @foreach ([
            ['authors', 'Автори', 'people', 'Інформація про авторів'],
            ['categories', 'Категорії', 'collection', 'Розділи літератури'],
            ['book-copies', 'Примірники', 'journal-bookmark', 'Облік фонду'],
            ['users', 'Користувачі', 'person-gear', 'Управління обліковими записами'],
            ['loans', 'Видачі', 'arrow-left-right', 'Видача та повернення книг'],
            ['reservations', 'Бронювання', 'bookmark-star', 'Керування бронюваннями']
        ] as [$entity, $label, $icon, $description])
            @can('library.viewAny', $entity)
                <div class="col-md-4">
                    <a class="card h-100 dashboard-module"
                       href="{{ url('/'.$entity) }}">
                        <div class="card-body">
                            <i class="bi bi-{{ $icon }} fs-4"></i>
                            <h5 class="mt-2">{{ $label }}</h5>
                            <div class="text-muted">{{ $description }}</div>
                        </div>
                    </a>
                </div>
            @endcan
        @endforeach
    </div>

    <h4 class="mb-3">Останні додані книги</h4>

    <div class="card">
        <div class="list-group list-group-flush rounded-3">
            @forelse ($latestBooks as $book)
                <a href="{{ route('books.show', $book) }}"
                   class="list-group-item list-group-item-action p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon">
                            <i class="bi bi-book"></i>
                        </span>

                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $book->title }}</div>
                            <small class="text-muted">
                                {{ $book->authors->map(
                                    fn ($author) => $author->first_name.' '.$author->last_name
                                )->implode(', ') }}
                                · {{ $book->category?->name }}
                            </small>
                        </div>

                        <i class="bi bi-chevron-right text-muted"></i>
                    </div>
                </a>
            @empty
                <div class="p-4 text-muted">
                    Книги ще не додано.
                </div>
            @endforelse
        </div>
    </div>

</x-layout>
