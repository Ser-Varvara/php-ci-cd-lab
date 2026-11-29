@extends('layouts.app')

@section('title', 'Головна сторінка')

@section('content')
    <h1 class="mb-3">Автоматизована бібліотечна система</h1>

    <p class="text-muted">
        Система управління бібліотечним фондом,
        читачами, видачею та бронюванням книг.
    </p>

    <div class="row g-3">
        @foreach ([
            ['Книги', '/books', 'Управління каталогом книг'],
            ['Автори', '/authors', 'Інформація про авторів'],
            ['Категорії', '/categories', 'Категорії літератури'],
            ['Примірники', '/book-copies', 'Облік примірників книг'],
            ['Користувачі', '/users', 'Управління читачами'],
            ['Видачі', '/loans', 'Видача та повернення книг'],
            ['Бронювання', '/reservations', 'Управління бронюваннями']
        ] as [$title, $url, $description])
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $title }}</h5>
                        <p class="card-text">{{ $description }}</p>
                        <a href="{{ url($url) }}" class="btn btn-primary">
                            Перейти
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
