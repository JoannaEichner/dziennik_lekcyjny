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
        <strong>Rola:</strong> {{ $user->role }}
    </p>

    <p>
        <strong>Data utworzenia konta:</strong>
        {{ $user->created_at->format('d.m.Y H:i') }}
    </p>

    <a href="{{ route('users.index') }}">
        Wróć do listy użytkowników
    </a>
@endsection