@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="mb-4">{{ $book->title }}</h1>

        <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p><strong>Рік видання:</strong> {{ $book->year }}</p>

        <p><strong>Автори:</strong>
            @foreach ($book->authors as $author)
                {{ $author->first_name }}
                {{ $author->last_name }}@if (!$loop->last), @endif
            @endforeach
        </p>

        <p><strong>Категорія:</strong>
            {{ $book->category?->name ?? 'Не вказано' }}
        </p>

        <p><strong>Опис:</strong> {{ $book->description }}</p>
        <p><strong>Кількість примірників:</strong> {{ $book->copies->count() }}</p>

        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            Назад до каталогу
        </a>
    </div>
</div>
@endsection
