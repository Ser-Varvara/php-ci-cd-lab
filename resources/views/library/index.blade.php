@extends('layouts.app')

@section('title', $title)

@section('content')

@php
    $descriptions = [
        'authors' => 'Автори творів бібліотечного фонду',
        'categories' => 'Тематичні розділи бібліотеки',
        'book-copies' => 'Облік фізичних примірників книг',
        'users' => 'Облікові записи та права доступу',
        'loans' => 'Облік виданих та повернених книг',
        'reservations' => 'Управління бронюваннями книг',
    ];

    $createLabels = [
        'authors' => 'Додати автора',
        'categories' => 'Додати категорію',
        'book-copies' => 'Додати примірник',
        'users' => 'Додати користувача',
        'loans' => 'Видати книгу',
        'reservations' => 'Забронювати книгу',
    ];

    $placeholders = [
        'authors' => 'Ім’я або прізвище автора',
        'categories' => 'Назва категорії',
        'book-copies' => 'Книга або інвентарний номер',
        'users' => 'Ім’я або email',
        'loans' => 'Книга або користувач',
        'reservations' => 'Книга або користувач',
    ];

    $statuses = match ($entity) {
        'loans' => [
            'active' => 'Активні',
            'overdue' => 'Прострочені',
            'returned' => 'Повернені',
        ],
        'book-copies', 'reservations' => $options['status'],
        default => [],
    };
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1">{{ $title }}</h1>
        <div class="text-muted">{{ $descriptions[$entity] }}</div>
    </div>

    @can('library.create', $entity)
        <a href="/{{ $entity }}/create" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            {{ $createLabels[$entity] }}
        </a>
    @endcan
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/{{ $entity }}">
            <div class="row g-3 align-items-end">

                <div class="col-md">
                    <label class="form-label">Пошук</label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="{{ $placeholders[$entity] }}"
                           class="form-control"
                           maxlength="100">
                </div>

                @if (count($statuses))
                    <div class="col-md-3">
                        <label class="form-label">Статус</label>

                        <select name="status" class="form-select">
                            <option value="">Усі статуси</option>

                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(request('status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if ($entity === 'users')
                    <div class="col-md-3">
                        <label class="form-label">Роль</label>

                        <select name="role" class="form-select">
                            <option value="">Усі ролі</option>

                            @foreach ($options['role'] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(request('role') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-auto">
                    <button class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Знайти
                    </button>

                    <a href="/{{ $entity }}"
                       class="btn btn-outline-secondary">
                        Скинути
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="text-muted mb-3">
    Знайдено записів: <strong>{{ $items->total() }}</strong>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>№</th>

                @foreach ($fields as $name => $label)
                    @if ($name !== 'password')
                        <th>{{ $label }}</th>
                    @endif
                @endforeach

                @if (in_array($entity, ['authors', 'categories']))
                    <th>Кількість книг</th>
                @endif

                @if ($entity === 'loans')
                    <th>Статус</th>
                    <th>Прострочення</th>
                    <th>Штраф</th>
                @endif

                <th>Дії</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>

                    @foreach ($fields as $name => $label)
                        @if ($name !== 'password')
                            <td>
                                @if (in_array($name, ['status', 'role']))
                                    <x-library-status :value="$item->$name"/>
                                @elseif (str_ends_with($name, '_date'))
                                    {{ $item->$name
                                        ? \Carbon\Carbon::parse($item->$name)->format('d.m.Y')
                                        : '—' }}
                                @else
                                    {{ $options[$name][$item->$name]
                                        ?? $item->$name ?? '—' }}
                                @endif
                            </td>
                        @endif
                    @endforeach

                    @if (in_array($entity, ['authors', 'categories']))
                        <td>
                            <span class="book-count">
                                <i class="bi bi-book me-1"></i>
                                {{ $item->books_count }}
                            </span>
                        </td>
                    @endif

                    @if ($entity === 'loans')
                        <td>
                            <x-library-status :value="$item->return_date
                                ? 'returned'
                                : (\Carbon\Carbon::parse($item->due_date)->lt(today())
                                    ? 'overdue' : 'active')"/>
                        </td>
                    @endif

                    @if ($entity === 'loans')
                        <td>
                            @if ($item->overdue_days > 0)
                                <span class="text-danger fw-semibold">
                                    {{ $item->overdue_days }} дн.
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td>
                            @if ($item->penalty > 0)
                                <span class="penalty-value">
                                    {{ number_format($item->penalty, 2, ',', ' ') }} грн
                                </span>
                            @else
                                <span class="text-success">0 грн</span>
                            @endif
                        </td>
                    @endif

                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @if ($entity === 'loans')
                                @include('library._return-request', ['loan' => $item])
                            @endif
                            @if ($entity === 'reservations')
                                @include('library._reservation-actions')
                            @endif
                            <a href="/{{ $entity }}/{{ $item->id }}"
                               class="btn btn-primary btn-sm"
                               title="Переглянути">
                                <i class="bi bi-eye"></i>
                            </a>

                            @can('library.manage', $entity)
                                @if ($entity === 'loans' && ! $item->return_date)
                                    <form method="POST"
                                          action="{{ route('loans.return', $item, false) }}"
                                          onsubmit="return confirm('Підтвердити повернення книги?')">
                                        @csrf

                                        <button class="btn btn-success btn-sm"
                                                title="Повернути книгу">
                                            <i class="bi bi-arrow-return-left me-1"></i>
                                            {{ $item->return_requested_at
                                                ? 'Підтвердити повернення'
                                                : 'Повернути' }}
                                        </button>
                                    </form>
                                @endif
                            @endcan

                            @can('library.manage', $entity)
                                <a href="/{{ $entity }}/{{ $item->id }}/edit"
                                   class="btn btn-warning btn-sm"
                                   title="Редагувати">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST"
                                      action="/{{ $entity }}/{{ $item->id }}"
                                      onsubmit="return confirm('Видалити цей запис?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            title="Видалити">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="100" class="text-center py-5">
                        <i class="bi bi-search fs-2 text-muted"></i>
                        <h5 class="mt-3">Записів не знайдено</h5>
                        <div class="text-muted">
                            Спробуйте змінити параметри пошуку
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $items->links('pagination::bootstrap-5') }}

@endsection
