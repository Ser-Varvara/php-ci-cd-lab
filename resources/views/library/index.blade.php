@extends('layouts.app')

@section('title', $title)

@section('content')
    @php
        $role = auth()->user()?->role;

        $canManage = match ($entity) {
            'users' => $role === 'admin',
            default => $role === 'librarian',
        };

        $canCreate = $canManage
            || ($entity === 'reservations' && $role === 'reader');
    @endphp
    <h1 class="mb-4">{{ $title }}</h1>

    @if ($canCreate)
        <a href="/{{ $entity }}/create"
        class="btn btn-success mb-3">
            Додати запис
        </a>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>

                    @foreach ($fields as $name => $label)
                        @if ($name !== 'password')
                            <th>{{ $label }}</th>
                        @endif
                    @endforeach

                    <th>Дії</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>

                        @foreach ($fields as $name => $label)
                            @if ($name !== 'password')
                                <td>
                                    {{ $options[$name][$item->$name]
                                        ?? $item->$name ?? '—' }}
                                </td>
                            @endif
                        @endforeach

                        <td>
                            <a href="/{{ $entity }}/{{ $item->id }}"
                               class="btn btn-primary btn-sm">
                                Переглянути
                            </a>

                            @if ($canManage)
                                <a href="/{{ $entity }}/{{ $item->id }}/edit"
                                class="btn btn-warning btn-sm">
                                    Редагувати
                                </a>

                                <form method="POST"
                                    action="/{{ $entity }}/{{ $item->id }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Видалити запис?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Видалити
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100" class="text-center">
                            Записи відсутні
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links('pagination::bootstrap-5') }}
@endsection
