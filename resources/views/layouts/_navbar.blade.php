
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            Бібліотечна система
        </a>

        <div class="navbar-nav flex-row flex-wrap gap-3">
            <a class="nav-link" href="{{ route('books.index') }}">Книги</a>
            <a class="nav-link" href="{{ url('/authors') }}">Автори</a>
            <a class="nav-link" href="{{ url('/categories') }}">Категорії</a>
            @auth
                <a class="nav-link" href="{{ url('/book-copies') }}">
                    Примірники
                </a>

                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ url('/users') }}">
                        Користувачі
                    </a>
                @endif

                <a class="nav-link" href="{{ route('loans.index') }}">
                    Видачі
                </a>

                <a class="nav-link" href="{{ url('/reservations') }}">
                    Бронювання
                </a>
            @endauth

            @guest
                <a class="nav-link" href="{{ route('login') }}">
                    Увійти
                </a>

                <a class="nav-link" href="{{ route('register') }}">
                    Реєстрація
                </a>
            @endguest

            @auth
                <span class="nav-link text-info">
                    {{ auth()->user()->name }}
                    ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-light">
                        Вийти
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
