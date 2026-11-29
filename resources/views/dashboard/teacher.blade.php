
@extends('layouts.app')

@section('title', 'Panel nauczyciela')

@section('content')
    <h2>Panel nauczyciela</h2>

    <p>Witaj, {{ Auth::user()->name }}!</p>

    <p>
        W tym panelu możesz wystawiać oceny uczniom,
        przeglądać oceny oraz historię ich zmian.
    </p>

    <h3>Dostępne funkcje</h3>

    <ul>
        <li>
            <a href="{{ route('grades.create') }}">
                Wystaw ocenę
            </a>
        </li>

        <li>
            <a href="{{ route('grades.index') }}">
                Przeglądaj oceny i ich historię
            </a>
        </li>
    </ul>
@endsection
