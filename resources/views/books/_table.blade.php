<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>№</th>
                <th>Назва</th>
                <th>ISBN</th>
                <th>Рік видання</th>
                <th>Автори</th>
                <th>Категорія</th>
                <th>Доступність</th>
                    <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr class="{{ $book->free_copies_count === 0 ? 'book-row-unavailable' : '' }}">
                    <td>{{ $books->firstItem() + $loop->index }}</td>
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
                            @if ($book->free_copies_count > 1)
                                <span class="availability available">
                                    Доступно: {{ $book->free_copies_count }}
                                </span>
                            @elseif ($book->free_copies_count === 1)
                                <span class="availability last-copy">
                                    Останній примірник
                                </span>
                            @else
                                <span class="library-status status-gray">
                                    Недоступна
                                </span>
                            @endif
                        </td>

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

