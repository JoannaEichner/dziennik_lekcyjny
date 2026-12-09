@extends('layouts.app')

@section('title', 'Dodaj użytkownika')

@section('content')

    <h2>Dodaj nowego użytkownika</h2>

    <form method="POST" action="{{  route('users.store')}}" novalidate>
        @csrf

        <div>
            <label for="first_name">Imię:</label>
            <input type="text" name="first_name" id="first_name"
                value="{{ old('first_name') }}" required>

            @error('first_name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="last_name">Nazwisko:</label>
            <input type="text" name="last_name" id="last_name"
                value="{{ old('last_name') }}" required>

            @error('last_name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Adres e-mail:</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role">Rola:</label>
            <select id="role" name="role" required>
                <option value="">Wybierz rolę</option>
                <option value="student" @selected(old('role') === 'student')>
                    Uczeń
                </option>
                <option value="teacher" @selected(old('role') === 'teacher')>
                    Nauczyciel
                </option>
            </select>

            @error('role')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Hasło początkowe:</label>
            <input type="password" id="password" name="password" required>

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Potwierdź hasło:</label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation" required>
        </div>

        <button type="submit">Dodaj użytkownika</button>

    </form>

@endsection