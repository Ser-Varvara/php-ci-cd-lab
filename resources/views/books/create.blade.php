@extends('layouts.app')

@section('title', 'Додавання книги')

@section('content')
<h1 class="mb-4">Додавання книги</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('books.storeForm') }}">
            @csrf
            @include('books.form')
        </form>
    </div>
</div>
@endsection
