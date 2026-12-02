@extends('layouts.app')

@section('title', 'Каталог книг')

@section('content')
<h1 class="mb-4">Каталог книг</h1>

@can('create', \App\Models\Book::class)
    <a href="{{ route('books.create') }}" class="btn btn-success mb-3">
        Додати книгу
    </a>
@endcan
@include('books._filters')

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Назва</th>
                <th>ISBN</th>
                <th>Рік видання</th>
                <th>Автори</th>
                <th>Категорія</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ $book->year }}</td>
                    <td>
                        @foreach ($book->authors as $author)
                            {{ $author->first_name }}
                            {{ $author->last_name }}@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $book->category?->name ?? 'Не вказано' }}</td>
                    <td>
                        <a href="{{ route('books.show', $book) }}"
                           class="btn btn-primary btn-sm">Переглянути</a>

                        @can('update', $book)
                            <a href="{{ route('books.edit', $book->id) }}"
                            class="btn btn-warning btn-sm">
                                Редагувати
                            </a>
                        @endcan

                        @can('delete', $book)
                            <form method="POST"
                                action="{{ route('books.destroy', $book) }}"
                                class="d-inline"
                                onsubmit="return confirm('Видалити книгу?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Видалити
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Книги відсутні</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $books->links('pagination::bootstrap-5') }}
@endsection
