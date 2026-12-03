@props(['book'])

@php
    $colors = [
        ['#24475c', '#7bb8b2'],
        ['#553c67', '#bc9ad4'],
        ['#784b3d', '#e6bc87'],
        ['#355848', '#a8c9a3'],
        ['#344275', '#a9b5ec'],
        ['#813f56', '#e6a7ba'],
        ['#6c542e', '#dfc78b'],
        ['#374151', '#a7b7cb'],
    ];

    [$dark, $light] = $colors[$book->id % count($colors)];
@endphp

<div class="book-cover"
     style="--cover-dark: {{ $dark }}; --cover-light: {{ $light }}">

    <div class="book-cover-decoration"></div>

    <div class="book-cover-author">
        {{ $book->authors->map(
            fn ($author) => $author->first_name.' '.$author->last_name
        )->implode(', ') }}
    </div>

    <div class="book-cover-title">
        {{ $book->title }}
    </div>

    <i class="bi bi-book-half book-cover-symbol"></i>

    <div class="book-cover-footer">
        BIBLIOTECA · {{ $book->year }}
    </div>
</div>
