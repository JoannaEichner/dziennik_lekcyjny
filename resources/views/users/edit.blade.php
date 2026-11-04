@extends('layouts.app')

@section('title', 'Edytuj użytkownika')

@section('content')
    <h2>Edytuj użytkownika</h2>
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Imię i nazwisko:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Adres e-mail:</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role">Rola:</label>
            <select id="role" name="role" required>
                <option value="student"
                    @selected(old('role', $user->role) === 'student')>
                    Uczeń
                </option>

                <option value="teacher"
                    @selected(old('role', $user->role) === 'teacher')>
                    Nauczyciel
                </option>

                <option value="admin"
                    @selected(old('role', $user->role) === 'admin')>
                    Administrator
                </option>
            </select>

            @error('role')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Zapisz zmiany</button>
    </form>

    <p>
        <a href="{{ route('users.index') }}">
            Wróć do listy użytkowników
        </a>
    </p>
@endsection