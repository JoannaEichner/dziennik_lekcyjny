
@extends('layouts.app')

@section('title', 'Panel ucznia')

@section('content')
    <h2>Panel ucznia</h2>

    <p>Witaj, {{ Auth::user()->name }}!</p>

    <p>
        W tym panelu możesz przeglądać swoje oceny
        oraz historię ich zmian.
    </p>

    <h3>Dostępne funkcje</h3>

    <ul>
        <li>
            <a href="{{ route('grades.index') }}">
                Moje oceny i historia zmian
            </a>
        </li>
    </ul>
@endsection
