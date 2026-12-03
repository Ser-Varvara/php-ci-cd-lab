@extends('layouts.app')

@section('title', 'Каталог книг')

@section('content')
@php
    $defaultView = in_array(auth()->user()?->role, ['admin', 'librarian'])
        ? 'table' : 'grid';

    $catalogView = request('view', $defaultView) === 'table'
        ? 'table' : 'grid';
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="mb-1">Каталог книг</h1>
        <div class="text-muted">
            Знайдіть свою наступну улюблену книгу
        </div>
    </div>

    @can('create', \App\Models\Book::class)
        <a href="{{ route('books.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Додати книгу
        </a>
    @endcan
</div>

<div class="card mb-4">
    <div class="card-body pb-0">
        @include('books._filters')
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="text-muted">
        Знайдено книг: <strong>{{ $books->total() }}</strong>
    </div>

    <div class="btn-group">
        <a href="{{ route('books.index', array_merge(request()->query(), ['view' => 'grid', 'page' => 1]), false) }}"
           class="btn {{ $catalogView === 'grid' ? 'btn-primary' : 'btn-outline-secondary' }}"
           title="Картки">
            <i class="bi bi-grid"></i>
        </a>

        <a href="{{ route('books.index', array_merge(request()->query(), ['view' => 'table', 'page' => 1]), false) }}"
           class="btn {{ $catalogView === 'table' ? 'btn-primary' : 'btn-outline-secondary' }}"
           title="Таблиця">
            <i class="bi bi-list-ul"></i>
        </a>
    </div>
</div>

@if ($catalogView === 'table')
    @include('books._table')
@else
    <div class="row g-4 mb-4">
        @forelse ($books as $book)
            <div class="col-sm-6 col-lg-4 col-xxl-3">
                <article class="card catalog-card h-100 {{ $book->free_copies_count == 0 ? 'book-unavailable' : '' }}">

                    @if ($book->free_copies_count > 0 || in_array(auth()->user()?->role, ['admin', 'librarian']))
                        <a href="{{ route('books.show', $book) }}"
                           class="catalog-cover-link">
                            <x-book-cover :book="$book"/>
                        </a>
                    @else
                        <div class="catalog-cover-link">
                            <x-book-cover :book="$book"/>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted mb-2">
                            {{ $book->category?->name }}
                            · {{ $book->year }}
                        </div>

                        <h5>{{ $book->title }}</h5>

                        <p class="text-muted small">
                            {{ $book->authors->map(
                                fn ($author) => $author->first_name.' '.$author->last_name
                            )->implode(', ') }}
                        </p>

                        <div class="mb-3">
                            @if ($book->free_copies_count > 1)
                                <span class="availability available">
                                    <i class="bi bi-check-circle"></i>
                                    Доступно: {{ $book->free_copies_count }}
                                </span>
                            @elseif ($book->free_copies_count === 1)
                                <span class="availability last-copy">
                                    <i class="bi bi-exclamation-circle"></i>
                                    Останній примірник
                                </span>
                            @else
                                <span class="availability unavailable">
                                    <i class="bi bi-slash-circle"></i>
                                    Недоступна
                                </span>
                            @endif
                        </div>

                        @if ($book->free_copies_count > 0 || in_array(auth()->user()?->role, ['admin', 'librarian']))
                            <a href="{{ route('books.show', $book) }}"
                               class="btn btn-primary w-100 mt-auto">
                                Детальніше
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @else
                            <button class="btn btn-secondary w-100 mt-auto" disabled>
                                <i class="bi bi-lock me-1"></i>
                                Недоступна
                            </button>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card text-center p-5">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <h4 class="mt-3">Книг не знайдено</h4>
                    <p class="text-muted">
                        Спробуйте змінити параметри пошуку.
                    </p>
                    <a href="{{ route('books.index') }}"
                       class="btn btn-primary mx-auto">
                        Повернутися до каталогу
                    </a>
                </div>
            </div>
        @endforelse
    </div>
@endif

{{ $books->links('pagination::bootstrap-5') }}
@endsection
