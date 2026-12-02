@extends('layouts.app')

@section('title', 'Вхід у систему')

@section('content')
<div class="card mx-auto shadow-sm" style="max-width: 450px;">
    <div class="card-header">
        <h3>Вхід у систему</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form.input name="email" label="Електронна пошта" type="email" required />

            <x-form.input name="password" label="Пароль" type="password" required />

            <div class="form-check mb-3">
                <input type="checkbox" name="remember"
                       id="remember" class="form-check-input">

                <label for="remember" class="form-check-label">
                    Запам'ятати мене
                </label>
            </div>

            <button class="btn btn-primary w-100" type="submit">
                Увійти
            </button>
        </form>
    </div>
</div>
@endsection