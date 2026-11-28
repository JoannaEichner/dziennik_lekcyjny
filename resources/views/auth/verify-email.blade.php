
@extends('layouts.app')

@section('title', 'Aktywacja konta')

@section('content')
    <h2>Aktywacja konta</h2>

    <p>
        Aby korzystać z Dziennika Lekcyjnego,
        musisz potwierdzić swój adres e-mail.
    </p>

    <p>
        Na Twój adres e-mail został wysłany link aktywacyjny.
        Kliknij go, aby aktywować konto.
    </p>

    
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form action="{{ route('verification.send') }}" method="POST">
        @csrf

        <button type="submit" class="btn">
            Wyślij link aktywacyjny ponownie
        </button>
    </form>

    <p>
        Jeżeli testujesz aplikację lokalnie,
        wiadomość znajdziesz w pliku
        <strong>storage/logs/laravel.log</strong>.
    </p>
@endsection
