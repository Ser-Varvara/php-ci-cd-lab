@if (! $loan->return_date)
    @if ($loan->return_requested_at)
        <span class="library-status status-orange">
            <i class="bi bi-clock-history"></i>
            Очікує повернення
        </span>
    @elseif (auth()->user()?->role === 'reader'
        && $loan->user_id === auth()->id())
        <form method="POST"
              action="{{ route('loans.requestReturn', $loan, false) }}"
              onsubmit="return confirm('Надіслати запит на повернення?')">
            @csrf

            <button class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-return-left me-1"></i>
                Запросити повернення
            </button>
        </form>
    @endif
@endif
