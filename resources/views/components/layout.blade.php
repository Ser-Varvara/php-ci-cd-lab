@props(['title' => 'Бібліотечна система'])

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
</head>
<body>

<div class="library-shell">
    @include('layouts._navbar')

    <div class="library-content">
        <header class="library-topbar">
            <div class="text-muted">
                <i class="bi bi-house me-1"></i>
                Biblioteca / {{ $title }}
            </div>

            @auth
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon">
                        <i class="bi bi-person"></i>
                    </span>
                    <div>
                        <div class="fw-semibold">
                            {{ auth()->user()->name }}
                        </div>
                        <small class="text-muted">
                            {{ match(auth()->user()->role) {
                                'admin' => 'Адміністратор',
                                'librarian' => 'Бібліотекар',
                                default => 'Читач'
                            } }}
                        </small>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Увійти
                </a>
            @endauth
        </header>

        <main class="library-main">
            @include('layouts._flash')

            {{ $slot }}
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
