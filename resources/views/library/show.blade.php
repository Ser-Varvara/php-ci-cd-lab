
@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1 class="mb-4">{{ $title }} — детальний перегляд</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $item->id }}</p>

            @foreach ($fields as $name => $label)
                @if ($name !== 'password')
                    <p>
                        <strong>{{ $label }}:</strong>
                        {{ $options[$name][$item->$name]
                            ?? $item->$name ?? '—' }}
                    </p>
                @endif
            @endforeach

            <a href="/{{ $entity }}" class="btn btn-secondary">
                Назад
            </a>
        </div>
    </div>

    @if ($entity === 'categories')
        <h2 class="mb-3">Книги цієї категорії</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Назва</th>
                        <th>ISBN</th>
                        <th>Рік видання</th>
                        <th>Автори</th>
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
                            <td>
                                <a href="{{ route('books.show', $book) }}"
                                   class="btn btn-primary btn-sm">
                                    Переглянути
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                У цій категорії немає книг
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $books->links('pagination::bootstrap-5') }}
    @endif
@endsection
