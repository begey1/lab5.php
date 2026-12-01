<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Інтернет-блог')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Інтернет-блог</a>

            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('home') }}">Головна</a>
                <a class="nav-link" href="{{ route('posts.index') }}">Дописи</a>

                @auth
                    <a class="nav-link" href="{{ route('posts.create') }}">Створити допис</a>
                @endauth

                <a class="nav-link" href="{{ route('categories.index') }}">Категорії</a>
            </div>

            <div class="navbar-nav align-items-lg-center">
                @guest
                    <a class="nav-link" href="{{ route('login') }}">Увійти</a>
                    <a class="nav-link" href="{{ route('register') }}">Реєстрація</a>
                @endguest

                @auth
                    <span class="navbar-text text-white me-3">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            Вийти
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <h5>Помилки під час заповнення форми:</h5>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="text-center text-muted py-4">
        <small>Інтернет-блог — навчальний проєкт</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
