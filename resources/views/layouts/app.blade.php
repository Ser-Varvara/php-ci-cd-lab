<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Бібліотечна система')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            Бібліотечна система
        </a>

        <div class="navbar-nav flex-row flex-wrap gap-3">
            <a class="nav-link" href="{{ route('books.index') }}">Книги</a>
            <a class="nav-link" href="{{ url('/authors') }}">Автори</a>
            <a class="nav-link" href="{{ url('/categories') }}">Категорії</a>
            <a class="nav-link" href="{{ url('/book-copies') }}">Примірники</a>
            <a class="nav-link" href="{{ url('/users') }}">Користувачі</a>
            <a class="nav-link" href="{{ route('loans.index') }}">Видачі</a>
            <a class="nav-link" href="{{ url('/reservations') }}">Бронювання</a>
        </div>
    </div>
</nav>

<main class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
