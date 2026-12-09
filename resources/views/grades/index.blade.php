@extends('layouts.app')

@section('title', 'Lista ocen')

@section('content')
    <h2>Lista ocen</h2>
    <form method="GET" action="{{ route('grades.index') }}">
        @if (auth()->user()->role !== 'student')
            <label for="student_id">Uczeń:</label>
            <select name="student_id" id="student_id">
                <option value="">Wszyscy uczniowie</option>

                @foreach ($students as $student)
                    <option value="{{ $student->id }}"
                        @selected(request('student_id') == $student->id)>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        @endif

        <label for="subject_id">Przedmiot:</label>
        <select name="subject_id" id="subject_id">
            <option value="">Wszystkie przedmioty</option>

            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}"
                    @selected(request('subject_id') == $subject->id)>
                    {{ $subject->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtruj</button>
        <a href="{{ route('grades.index') }}">Wyczyść filtry</a>
    </form>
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
                    <td>{{ ucfirst(str_replace('_', ' ', $grade->grade_type)) }}</td>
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