<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', [HomeController::class, 'index']);

Route::view('/admin/dashboard', 'dashboard.admin')
    ->name('dashboard.admin')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::view('/teacher/dashboard', 'dashboard.teacher')
    ->name('dashboard.teacher')
    ->middleware(['auth', 'verified', 'role:teacher']);

Route::view('/student/dashboard', 'dashboard.student')
    ->name('dashboard.student')
    ->middleware(['auth', 'verified', 'role:student']);

Route::get('/users', [UserController::class, 'index'])
    ->name('users.index')
    ->middleware(['auth', 'verified', 'role:admin']);
    
Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy')
    ->middleware(['auth', 'verified', 'role:admin']);

Route::get('/grades', [GradeController::class, 'index'])
    ->name('grades.index')
    ->middleware(['auth', 'verified', 'verified']);

Route::get('/grades/create', [GradeController::class, 'create'])
    ->name('grades.create')
    ->middleware(['auth', 'verified', 'role:teacher,admin']);

Route::post('/grades', [GradeController::class, 'store'])
    ->name('grades.store')
    ->middleware(['auth', 'verified', 'role:teacher,admin']);

Route::get('/grades/{grade}/edit', [GradeController::class, 'edit'])
    ->middleware(['auth', 'verified', 'role:teacher,admin'])
    ->name('grades.edit');

Route::put('/grades/{grade}', [GradeController::class, 'update'])
    ->middleware(['auth', 'verified', 'role:teacher,admin'])
    ->name('grades.update');

Route::get('/grades/{grade}/history', [GradeController::class, 'history'])
    ->middleware('auth', 'verified')
    ->name('grades.history');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/grades')
        ->with('success', 'Adres e-mail został potwierdzony. Konto jest aktywne.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return redirect('/grades');
    }

    $request->user()->sendEmailVerificationNotification();

    return back()->with(
        'success',
        'Link aktywacyjny został wysłany ponownie.'
    );
})->middleware(['auth', 'throttle:6,1'])
  ->name('verification.send');


