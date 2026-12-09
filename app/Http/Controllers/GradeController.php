<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\GradeHistory;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Grade::with(['student', 'teacher', 'subject']);

        if ($user->role === 'student') {
            $query->where('student_id', $user->id);
        } elseif ($request->filled('student_id')) {
            $query->where('student_id', $request->integer('student_id'));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

        $grades = $query
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $students = User::where('role', 'student')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $subjects = Subject::orderBy('name')->get();

        return view('grades.index', [
            'grades' => $grades,
            'students' => $students,
            'subjects' => $subjects,
        ]);
    }
        
    public function create(): View
    {
        $subjects = Subject::orderBy('name')->get();

        $students = User::where('role', 'student')
            ->orderBy('name')
            ->get();

        return view('grades.create', [
            'subjects' => $subjects,
            'students' => $students,
        ]);
    }

    public function edit(Grade $grade): View
    {
        return view('grades.edit', [
            'grade' => $grade,
        ]);
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $validated = $request->validate([
            'grade' => [
                'required',
                'numeric',
                'in:1,2,2.5,3,3.5,4,4.5,5,5.5,6',
            ],
        ]);

        $oldGrade = $grade->grade;
        $newGrade = $validated['grade'];

        if ($oldGrade != $newGrade) {
            DB::transaction(function () use ($grade, $oldGrade, $newGrade, $request) {
                $grade->update([
                    'grade' => $newGrade,
                ]);

                GradeHistory::create([
                    'grade_id' => $grade->id,
                    'changed_by' => $request->user()->id,
                    'old_grade' => $oldGrade,
                    'new_grade' => $newGrade,
                ]);
            });
        }

        return redirect()
            ->route('grades.index')
            ->with('success', 'Ocena została zaktualizowana.');
    }

    public function history(Grade $grade): View
    {
        $user = auth()->user();

        if ($user->role === 'student' && $grade->student_id !== $user->id) {
            abort(403);
        }

        $grade->load([
            'student',
            'subject',
            'histories' => function ($query) {
                $query->with('changedBy')
                    ->orderBy('created_at', 'desc');
            },
        ]);

        return view('grades.history', [
            'grade' => $grade,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        //Walidacja danych przesłanych z formularza
        
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                'exists:users,id,role,student',
            ],
            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],
            'grade' => [
                'required',
                'numeric',
                'in:1,2,2.5,3,3.5,4,4.5,5,5.5,6',
            ],
            'grade_type' => [
                'required',
                'in:sprawdzian,kartkowka,odpowiedz,praca_domowa,aktywnosc,projekt',
            ],
        ]);

        //Wagi przypisane do poszczególnych rodzajów ocen
        $weights = [
            'sprawdzian' => 3,
            'kartkowka' => 2,
            'odpowiedz' => 2,
            'praca_domowa' => 1,
            'aktywnosc' => 1,
            'projekt' => 3,
        ];

        $weight = $weights[$validated['grade_type']];

        Grade::create([
            'student_id' => $validated['student_id'],
            'teacher_id' => $request->user()->id,
            'subject_id' => $validated['subject_id'],
            'grade' => $validated['grade'],
            'grade_type' => $validated['grade_type'],
            'weight' => $weight,
        ]);

        return redirect()
            ->route('grades.create')
            ->with('success', 'Ocena została dodana.');
    }
}