@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Реєстрація</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name">Ім'я</label>
            <input id="name" type="text" name="name"
                   value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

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

        <div>
            <label for="password_confirmation">Підтвердження пароля</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation" required>
        </div>

        <button type="submit">Зареєструватися</button>
    </form>

    <p>Вже маєте акаунт?
        <a href="{{ route('login') }}">Увійти</a>
    </p>
</div>
@endsection
