<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dziennik Lekcyjny')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Dziennik lekcyjny</h1>

        <nav>
            @auth
                <a href="{{ route('dashboard.' . Auth::user()->role) }}">
                    Mój panel
                </a>
            @else
                <a href="{{ url('/') }}">
                    Strona główna
                </a>
            @endauth
            <a href="/grades">Oceny</a>
            @auth
                @if (in_array(Auth::user()->role, ['teacher', 'admin']))
                    <a href="{{ route('grades.create') }}">Dodaj ocenę</a>
                @endif
            @endauth
            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('users.index') }}">
                        Użytkownicy
                    </a>
                @endif
            @endauth
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link">Wyloguj się</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Zaloguj się</a>
            @endauth
        </nav>
    </header>

    <hr>

    <main>
        @yield('content')
    </main>
    
</body>
</html>