
@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1 class="mb-4">{{ $title }} — детальний перегляд</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $item->id }}</p>

            @foreach ($fields as $name => $label)
                @if ($name !== 'password')
                    <p>
                        <strong>{{ $label }}:</strong>
                        {{ $options[$name][$item->$name]
                            ?? $item->$name ?? '—' }}
                    </p>
                @endif
            @endforeach

            <a href="/{{ $entity }}" class="btn btn-secondary">
                Назад
            </a>
        </div>
    </div>
@endsection
