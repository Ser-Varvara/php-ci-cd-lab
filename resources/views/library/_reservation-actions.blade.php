@if ($item->status === 'pending')
    @can('library.manage', 'reservations')
        <form method="POST"
              action="{{ route('reservations.confirm', $item, false) }}">
            @csrf

            <button class="btn btn-success btn-sm">
                <i class="bi bi-check-lg"></i>
                Підтвердити
            </button>
        </form>
    @endcan
@endif

@if ($item->status === 'confirmed')
    @can('library.manage', 'reservations')
        <form method="POST"
              action="{{ route('reservations.fulfill', $item, false) }}"
              onsubmit="return confirm('Видати заброньовану книгу?')">
            @csrf

            <button class="btn btn-success btn-sm">
                <i class="bi bi-book"></i>
                Видати
            </button>
        </form>
    @endcan
@endif

@if (in_array($item->status, ['pending', 'confirmed']))
    @if (
        auth()->user()?->role === 'librarian'
        || (auth()->user()?->role === 'reader'
            && $item->user_id === auth()->id())
    )
        <form method="POST"
              action="{{ route('reservations.cancel', $item, false) }}"
              onsubmit="return confirm('Скасувати бронювання?')">
            @csrf

            <button class="btn btn-outline-danger btn-sm">
                <i class="bi bi-x-lg"></i>
                Скасувати
            </button>
        </form>
    @endif
@endif
