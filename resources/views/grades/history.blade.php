
@extends('layouts.app')

@section('title', 'Historia zmian oceny')

@section('content')
    <h2>Historia zmian oceny</h2>

    <p>Uczeń: {{ $grade->student->name }}</p>
    <p>Przedmiot: {{ $grade->subject->name }}</p>
    <p>Aktualna ocena: {{ $grade->grade }}</p>

    <table>
        <thead>
            <tr>
                <th>Poprzednia ocena</th>
                <th>Nowa ocena</th>
                <th>Data zmiany</th>
                <th>Zmienił(a)</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($grade->histories as $history)
                <tr>
                    <td>{{ $history->old_grade }}</td>
                    <td>{{ $history->new_grade }}</td>
                    <td>{{ $history->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $history->changedBy->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Ta ocena nie była jeszcze zmieniana.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('grades.index') }}">Wróć do listy ocen</a>
    </p>
@endsection
