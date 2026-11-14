
@extends('layouts.app')

@section('title', 'Edycja oceny')

@section('content')
    <h2>Edycja oceny</h2>

    <p>Uczeń: {{ $grade->student->name }}</p>
    <p>Przedmiot: {{ $grade->subject->name }}</p>
    <p>Aktualna ocena: {{ $grade->grade }}</p>

    <form action="{{ route('grades.update', $grade) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="grade">Nowa ocena:</label>

            <select name="grade" id="grade" required>
                @foreach ([1, 2, 2.5, 3, 3.5, 4, 4.5, 5, 5.5, 6] as $value)
                    <option value="{{ $value }}"
                        @selected(old('grade', $grade->grade) == $value)>
                        {{ $value }}
                    </option>
                @endforeach
            </select>

            @error('grade')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Zapisz zmianę</button>
    </form>
@endsection
