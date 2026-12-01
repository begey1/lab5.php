@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Вхід</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Електронна пошта</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <label>
            <input type="checkbox" name="remember" value="1">
            Запам'ятати мене
        </label>

        <button type="submit">Увійти</button>
    </form>

    <p>Ще не маєте акаунта?
        <a href="{{ route('register') }}">Зареєструватися</a>
    </p>
</div>
@endsection
