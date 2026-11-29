@extends('layouts.app')

@section('title', 'Редагування запису')

@section('content')
    <h1 class="mb-4">{{ $title }} — редагування</h1>

    <div class="card">
        <div class="card-body">
            <form action="/{{ $entity }}/{{ $item->id }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('library.form')
            </form>
        </div>
    </div>
@endsection
