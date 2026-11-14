@extends('layouts.app')

@section('title', 'Lista ocen')

@section('content')
    <h2>Lista ocen</h2>
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Uczeń</th>
                <th>Przedmiot</th>
                <th>Ocena</th>
                <th>Rodzaj oceny</th>
                <th>Waga</th>
                <th>Wystawił(a)</th>
                <th>Data wystawienia</th>
                @if (in_array(auth()->user()->role, ['teacher', 'admin']))
                    <th>Akcje</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($grades as $grade)
                <tr>
                    <td>{{ $grade->student->name }}</td>
                    <td>{{ $grade->subject->name }}</td>
                    <td>{{ $grade->grade }}</td>
                    <td>{{ ucfirst($grade->grade_type) }}</td>
                    <td>{{ $grade->weight }}</td>
                    <td>{{ $grade->teacher->name }}</td>
                    <td>{{ $grade->created_at->format('d.m.Y H:i') }}</td>
                    @if (in_array(auth()->user()->role, ['teacher', 'admin']))
                        <td>
                            <a href="{{ route('grades.edit', $grade) }}">Edytuj</a>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ in_array(auth()->user()->role, ['teacher', 'admin']) ? 8 : 7 }}">
                        Brak ocen do wyświetlenia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <p>
        <a href="/">Powrót do strony głównej</a>
    </p>

@endsection