@props(['value'])

@php
    [$label, $style] = match ($value) {
        'available' => ['Доступний', 'green'],
        'borrowed' => ['Виданий', 'blue'],
        'lost' => ['Втрачений', 'red'],
        'pending' => ['Очікує', 'orange'],
        'confirmed' => ['Підтверджено', 'green'],
        'cancelled' => ['Скасовано', 'gray'],
        'completed' => ['Завершено', 'blue'],
        'active' => ['Активна', 'green'],
        'overdue' => ['Прострочена', 'red'],
        'returned' => ['Повернена', 'gray'],
        'admin' => ['Адміністратор', 'purple'],
        'librarian' => ['Бібліотекар', 'blue'],
        'reader' => ['Читач', 'green'],
        default => [$value, 'gray'],
    };
@endphp

<span class="library-status status-{{ $style }}">
    <span class="status-dot"></span>
    {{ $label }}
</span>
