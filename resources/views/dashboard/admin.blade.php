
@extends('layouts.app')

@section('title', 'Panel administratora')

@section('content')
    <h2>Panel administratora</h2>

    <p>Witaj, {{ Auth::user()->name }}!</p>

    <p>
        W tym panelu możesz zarządzać użytkownikami
        oraz ocenami w dzienniku lekcyjnym.
    </p>

    <h3>Dostępne funkcje</h3>

    <ul>
        <li>
            <a href="{{ route('users.index') }}">
                Zarządzaj użytkownikami
            </a>
        </li>

        <li>
            <a href="{{ route('grades.index') }}">
                Przeglądaj oceny
            </a>
        </li>

        <li>
            <a href="{{ route('grades.create') }}">
                Wystaw ocenę
            </a>
        </li>
    </ul>
@endsection
