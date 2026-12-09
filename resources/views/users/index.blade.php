@extends('layouts.app')

@section('title', 'Lista użytkowników')

@section('content')

    <h2>Lista użytkowników</h2>

    <p>
        <a href="{{ route('users.create') }}" class="btn">
            Dodaj użytkownika
        </a>
    </p>

    @if (session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
    @endif
    
    @error('delete')
        <p class="error">{{ $message }}</p>
    @enderror


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Imię i nazwisko</th>
                <th>Adres e-mail</th>
                <th>Rola</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    
                    <td>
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
                    </td>
                    <td>
                        <a href="{{ route('users.show', $user) }}">
                            Szczegóły
                        </a>
                        <a href="{{ route('users.edit', $user) }}">
                            Edytuj
                        </a>
                        <form method="POST"
                            action="{{ route('users.destroy', $user) }}"
                            onsubmit="return confirm('Czy na pewno chcesz usunąć tego użytkownika?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit">Usuń</button>
                        </form>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5">Brak użytkowników w bazie danych.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection


