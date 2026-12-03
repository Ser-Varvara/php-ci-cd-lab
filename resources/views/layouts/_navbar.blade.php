<aside class="library-sidebar">
    <a class="library-brand" href="{{ route('home') }}">
        <i class="bi bi-book-half"></i>
        Biblioteca
    </a>

    <div class="sidebar-heading">БІБЛІОТЕКА</div>

    <nav class="navbar-nav">
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
           href="{{ route('home') }}">
            <i class="bi bi-grid"></i>
            Огляд
        </a>

        <a class="nav-link {{ request()->is('books*') ? 'active' : '' }}"
           href="{{ route('books.index') }}">
            <i class="bi bi-book"></i>
            Книги
        </a>

        @foreach ([
            ['authors', 'Автори', 'person-lines-fill'],
            ['categories', 'Категорії', 'collection'],
            ['book-copies', 'Примірники', 'journal-bookmark'],
            ['users', 'Користувачі', 'people'],
            ['loans', 'Видачі', 'arrow-left-right'],
            ['reservations', 'Бронювання', 'bookmark-star'],
        ] as [$entity, $label, $icon])
            @can('library.viewAny', $entity)
                <a class="nav-link {{ request()->is($entity.'*') ? 'active' : '' }}"
                   href="{{ url('/'.$entity) }}">
                    <i class="bi bi-{{ $icon }}"></i>
                    {{ auth()->user()?->role === 'reader'
        ? match ($entity) {
            'loans' => 'Мої книги',
            'reservations' => 'Мої бронювання',
            default => $label,
        }
        : $label }}
                </a>
            @endcan
        @endforeach
    </nav>

    <div class="sidebar-heading mt-4">ОБЛІКОВИЙ ЗАПИС</div>

    <nav class="navbar-nav">
        @guest
            <a class="nav-link" href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right"></i>
                Увійти
            </a>

            <a class="nav-link" href="{{ route('register') }}">
                <i class="bi bi-person-plus"></i>
                Реєстрація
            </a>
        @endguest

        @auth
            @if (auth()->user()->role === 'reader')
                <a class="nav-link {{ request()->routeIs('reader.account') ? 'active' : '' }}"
                   href="/my-account">
                    <i class="bi bi-person-circle"></i>
                    Особистий кабінет
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link border-0 bg-transparent w-100"
                        type="submit">
                    <i class="bi bi-box-arrow-right"></i>
                    Вийти
                </button>
            </form>
        @endauth
    </nav>

    <div class="mt-auto pt-4 px-2">
        <small style="color: #94a3b8">
            Автоматизована бібліотечна система
            <br>© 2026 Biblioteca
        </small>
    </div>
</aside>
