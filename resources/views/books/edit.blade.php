@extends('layouts.app')

@section('title', 'Редагування книги')

@section('content')
<h1 class="mb-4">Редагування книги</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf
            @method('PUT')
            @include('books.form')
        </form>
    </div>
</div>
@endsection
