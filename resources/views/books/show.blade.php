@extends('layouts.app')

@section('title', $book->title)

@section('content')
<a href="{{ route('books.index') }}"
   class="btn btn-outline-secondary mb-4">
    <i class="bi bi-arrow-left me-1"></i>
    Назад до каталогу
</a>

<div class="card mb-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-4 col-xl-3">
                <x-book-cover :book="$book"/>
            </div>

            <div class="col-md-8 col-xl-9">
                <div class="text-muted mb-2">
                    {{ $book->category?->name ?? 'Без категорії' }}
                </div>

                <h1>{{ $book->title }}</h1>

                <h5 class="text-muted mb-4">
                    {{ $book->authors->map(
                        fn ($author) => $author->first_name.' '.$author->last_name
                    )->implode(', ') }}
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="book-info">
                            <small class="text-muted">ISBN</small>
                            <div class="fw-semibold">{{ $book->isbn }}</div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="book-info">
                            <small class="text-muted">Рік видання</small>
                            <div class="fw-semibold">{{ $book->year }}</div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="book-info">
                            <small class="text-muted">Усього примірників</small>
                            <div class="fw-semibold">
                                {{ $book->copies->count() }}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="book-info">
                            <small class="text-muted">Вільні примірники</small>
                            <div class="fw-semibold text-success">
                                {{ $book->free_copies_count }}
                            </div>
                        </div>
                    </div>
                </div>

                <h4>Про книгу</h4>

                <p class="text-muted">
                    {{ $book->description }}
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    @can('update', $book)
                        <a href="{{ route('books.edit', $book) }}"
                           class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i>
                            Редагувати
                        </a>
                    @endcan

                    @can('delete', $book)
                        <form method="POST"
                              action="{{ route('books.destroy', $book) }}"
                              onsubmit="return confirm('Видалити книгу?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Видалити
                            </button>
                        </form>
                    @endcan

                    @if (auth()->user()?->role === 'reader')
                        @php
                            $reserved = $book->reservations()
                                ->where('user_id', auth()->id())
                                ->whereIn('status', ['pending', 'confirmed'])
                                ->exists();

                            $freeCopies = $book->free_copies_count;
                        @endphp

                        @if ($reserved)
                            <a href="/reservations"
                               class="btn btn-outline-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Уже заброньовано
                            </a>
                        @elseif ($freeCopies > 0)
                            <form method="POST" action="/reservations">
                                @csrf

                                <input type="hidden"
                                       name="book_id"
                                       value="{{ $book->id }}">

                                <button class="btn btn-primary">
                                    <i class="bi bi-bookmark-plus me-1"></i>
                                    Забронювати книгу
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary" disabled>
                                Немає вільних примірників
                            </button>
                        @endif
                    @endif

                    @guest
                        <a href="{{ route('login') }}"
                           class="btn btn-primary">
                            Увійти до бібліотеки
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-3">Доступність примірників</h4>

<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Інвентарний номер</th>
                <th>Розташування</th>
                <th>Статус</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($book->copies as $copy)
                <tr>
                    <td>{{ $copy->inventory_number }}</td>
                    <td>{{ $copy->location }}</td>
                    <td>
                        <span class="availability {{ $copy->status === 'available' ? 'available' : 'unavailable' }}">
                            {{ match($copy->status) {
                                'available' => 'Доступний',
                                'borrowed' => 'Виданий',
                                'lost' => 'Втрачений',
                                'damaged' => 'Пошкоджений',
                                default => $copy->status
                            } }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Примірників немає
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
