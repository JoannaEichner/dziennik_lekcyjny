@extends('layouts.app')

@section('title', 'Szczegóły użytkownika')

@section('content')
    <h2>Szczegóły użytkownika</h2>

    <p>
        <strong>ID:</strong> {{ $user->id }}
    </p>

    <p>
        <strong>Imię i nazwisko:</strong> {{ $user->name }}
    </p>

    <p>
        <strong>Adres e-mail:</strong> {{ $user->email }}
    </p>

    <p>
        <strong>Rola:</strong> 
            @switch($user->role)
                @case('admin')
                    Administrator
                    @break

                @case('teacher')
                    Nauczyciel
                    @break

                @case('student')
                    Uczeń
                    @break
            @endswitch
    </p>

    <p>
        <strong>Data utworzenia konta:</strong>
        {{ $user->created_at->format('d.m.Y H:i') }}
    </p>

    <p>
        <a href="{{ route('users.edit', $user) }}" class="btn">
            Edytuj użytkownika
        </a>
    </p>

    <p>
        <a href="{{ route('users.index') }}">
            Wróć do listy użytkowników
        </a>
    </p>
@endsection