@extends('layouts.app')

@section('title', 'Edytuj użytkownika')

@section('content')
    <h2>Edytuj użytkownika</h2>
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="first_name">Imię:</label>
            <input type="text" name="first_name" id="first_name"
                value="{{ old('first_name', $user->first_name) }}" required>

            @error('first_name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="last_name">Nazwisko:</label>
            <input type="text" name="last_name" id="last_name"
                value="{{ old('last_name', $user->last_name) }}" required>

            @error('last_name')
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