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
                <th>Akcje</th>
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
                    <td>
                        <a href="{{ route('grades.history', $grade) }}">Historia</a>

                        @if (in_array(auth()->user()->role, ['teacher', 'admin']))
                            |
                            <a href="{{ route('grades.edit', $grade) }}">Edytuj</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Brak ocen do wyświetlenia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if ($grades->hasPages())
        <div class="pagination">
            @if ($grades->onFirstPage())
                <span>« Poprzednia</span>
            @else
                <a href="{{ $grades->previousPageUrl() }}">« Poprzednia</a>
            @endif

            <span>Strona {{ $grades->currentPage() }} z {{ $grades->lastPage() }}</span>

            @if ($grades->hasMorePages())
                <a href="{{ $grades->nextPageUrl() }}">Następna »</a>
            @else
                <span>Następna »</span>
            @endif
        </div>
    @endif
    <p>
        <a href="/">Powrót do strony głównej</a>
    </p>

@endsection