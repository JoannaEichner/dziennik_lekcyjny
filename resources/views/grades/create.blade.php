@extends('layouts.app')

@section('content')

    <h2>Dodawanie oceny</h2>
    
    @if (session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
    @endif

    <p>Wybierz ucznia, przedmiot oraz ocenę, którą chcesz wystawić.</p>

    <form action="{{ route('grades.store') }}" method="POST">
        @csrf

        <div>
            <label for="student_id">Uczeń:</label>

            <select name="student_id" id="student_id" required>
                <option value="">Wybierz ucznia</option>

                @foreach ($students as $student)
                    <option value="{{ $student->id }}"
                        @selected(old('student_id') == $student->id)>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>

            @error('student_id')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="subject_id">Przedmiot:</label>
            <select name="subject_id" id="subject_id" required>
                <option value="">Wybierz przedmiot</option>

                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}"
                        @selected(old('subject_id') == $subject->id)>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>

            @error('subject_id')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="grade">Ocena:</label>

            <select id="grade" name="grade" required>
                <option value="">-- Wybierz ocenę --</option>
                <option value="1" 
                    @selected(old('grade') == '1')>
                    1
                </option>
                @for ($i=4; $i <=12; $i++)
                    @php
                        $gradeValue = $i / 2;
                    @endphp

                    <option value="{{ $gradeValue }}"
                        @selected(old('grade') == $gradeValue)>
                        {{ $gradeValue }}
                    </option>
                @endfor
            </select>
            @error('grade')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description">Opis oceny</label>

            <select id="grade_type" name="grade_type" required>
                <option value="">-- Wybierz rodzaj oceny --</option>

                <option value="sprawdzian"
                    @selected(old('grade_type') == 'sprawdzian')>
                    Sprawdzian
                </option>

                <option value="kartkowka"
                    @selected(old('grade_type') == 'kartkowka')>
                    Kartkówka
                </option>

                <option value="odpowiedz"
                    @selected(old('grade_type') == 'odpowiedz')>
                    Odpowiedź ustna
                </option>

                <option value="praca_domowa"
                    @selected(old('grade_type') == 'praca_domowa')>
                    Praca domowa
                </option>

                <option value="aktywnosc"
                    @selected(old('grade_type') == 'aktywnosc')>
                    Aktywność
                </option>

                <option value="projekt"
                    @selected(old('grade_type') == 'projekt')>
                    Projekt
                </option>
            </select>
            @error('grade_type')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit">Dodaj ocenę</button>
        </div>
    </form>

    <p>
        <a href="/grades">Powrót do listy ocen</a>
    </p>

@endsection