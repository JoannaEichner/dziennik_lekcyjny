<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('name')->get();

        return view('users.index', [
            'users' => $users,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            
            'first_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s-]+$/u',],
            'last_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s-]+$/u',],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:student,teacher'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [ 
            'first_name.regex' => 'Imię może zawierać tylko litery, spacje i myślniki.',
            'last_name.regex' => 'Nazwisko może zawierać tylko litery, spacje i myślniki.',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('users.index')
            ->with('success', 'Użytkownik został dodany.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View
    {
        return view('users.show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        return view('users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s-]+$/u',],
            'last_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s-]+$/u',],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', 'in:student,teacher,admin'],
        ], [
            'first_name.regex' => 'Imię może zawierać tylko litery, spacje i myślniki.',
            'last_name.regex' => 'Nazwisko może zawierać tylko litery, spacje i myślniki.',
        ]);

        if (
            $user->role === 'admin'
            && $validated['role'] !== 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withErrors([
                    'role' => 'Nie można zmienić roli ostatniego administratora.',
                ])
                ->withInput();
        }

        $validated['name'] = $validated['first_name'] . ' ' . $validated['last_name'];

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Dane użytkownika zostały zaktualizowane.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        //Administrator nie może usunąć własnego konta
        if ($user->id === auth()->id()) {
        return redirect()
            ->route('users.index')
            ->withErrors([
                'delete' => 'Nie możesz usunąć własnego konta.',
            ]);
        }
        if ($user->receivedGrades()->exists() ||
        $user->givenGrades()->exists()) {
        return redirect()
            ->route('users.index')
            ->withErrors([
                'delete' => 'Nie można usunąć użytkownika powiązanego z ocenami.',
            ]);
        }
        
        if (
            $user->role === 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return redirect()
                ->route('users.index')
                ->withErrors([
                    'delete' => 'Nie można usunąć ostatniego administratora.',
                ]);
        }
        
        $user->delete();
        
        return redirect()
            ->route('users.index')
            ->with('success', 'Użytkownik został usunięty.');
    }
}
