
@extends('layouts.app')

@section('title', 'Додавання запису')

@section('content')
    <h1 class="mb-4">{{ $title }} — додавання</h1>

    <div class="card">
        <div class="card-body">
            <form action="/{{ $entity }}" method="POST">
                @csrf

                @include('library.form')
            </form>
        </div>
    </div>
@endsection
