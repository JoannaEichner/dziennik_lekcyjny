<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);

        if (Auth::attempt($validated)) {
            $request->session()->regenerate();

            return match (Auth::user()->role) {
                'admin' => redirect()->route('dashboard.admin'),
                'teacher' => redirect()->route('dashboard.teacher'),
                'student' => redirect()->route('dashboard.student'),
                default => abort(403),
            };
        }

        return back()
            ->withErrors([
                'email' => 'Nieprawidłowy adres e-mail lub hasło.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
