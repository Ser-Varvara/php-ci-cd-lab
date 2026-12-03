<x-layout title="Особистий кабінет">

    <section class="dashboard-hero mb-4">
        <h1>Вітаємо, {{ $user->name }}!</h1>

        <p>Ваш особистий кабінет бібліотеки</p>

        <a href="/books" class="btn btn-light">
            <i class="bi bi-book me-1"></i>
            Перейти до каталогу
        </a>
    </section>

    <div class="row g-3 mb-4">
        @foreach ($stats as [$label, $number, $icon])
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="stat-icon mb-2">
                            <i class="bi bi-{{ $icon }}"></i>
                        </span>

                        <div class="stat-number">{{ $number }}</div>
                        <div class="text-muted">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Мої книги</h4>

        <a href="/loans" class="btn btn-outline-primary btn-sm">
            Усі видачі
        </a>
    </div>

    <div class="card mb-4">
        <div class="list-group list-group-flush rounded-3">
            @forelse ($loans->take(5) as $loan)
                <div class="list-group-item p-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="stat-icon">
                            <i class="bi bi-book"></i>
                        </span>

                        <div class="flex-grow-1">
                            <div class="fw-semibold">
                                {{ $loan->bookCopy?->book?->title }}
                            </div>

                            <small class="text-muted">
                                Повернути до:
                                {{ \Carbon\Carbon::parse($loan->due_date)->format('d.m.Y') }}
                            </small>
                        </div>

                        <x-library-status :value="$loan->return_date
                            ? 'returned'
                            : ($loan->overdue_days > 0 ? 'overdue' : 'active')"/>

                        @include('library._return-request', ['loan' => $loan])

                        @if ($loan->penalty > 0)
                            <span class="penalty-value">
                                {{ $loan->penalty }} грн
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-4 text-muted">
                    Ви ще не отримували книги.
                </div>
            @endforelse
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Мої бронювання</h4>

        <a href="/reservations" class="btn btn-outline-primary btn-sm">
            Усі бронювання
        </a>
    </div>

    <div class="card">
        <div class="list-group list-group-flush rounded-3">
            @forelse ($reservations->take(5) as $item)
                <div class="list-group-item p-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="stat-icon">
                            <i class="bi bi-bookmark"></i>
                        </span>

                        <div class="flex-grow-1">
                            <div class="fw-semibold">
                                {{ $item->book?->title }}
                            </div>

                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($item->reservation_date)->format('d.m.Y') }}
                            </small>
                        </div>

                        <x-library-status :value="$item->status"/>

                        @include('library._reservation-actions')
                    </div>
                </div>
            @empty
                <div class="p-4 text-muted">
                    У вас поки немає бронювань.
                </div>
            @endforelse
        </div>
    </div>

</x-layout>
