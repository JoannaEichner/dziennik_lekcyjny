<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/users', [UserController::class, 'index'])
    ->name('users.index')
    ->middleware(['auth', 'role:admin']);
    
Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create')
    ->middleware(['auth', 'role:admin']);

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store')
    ->middleware(['auth', 'role:admin']);

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show')
    ->middleware(['auth', 'role:admin']);

Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit')
    ->middleware(['auth', 'role:admin']);

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update')
    ->middleware(['auth', 'role:admin']);

Route::get('/grades',[GradeController::class, 'index'])
    ->name('grades.index')
    ->middleware('auth');

Route::get('/grades/create', [GradeController::class, 'create'])
    ->name('grades.create')
    ->middleware(['auth', 'role:teacher,admin']);

Route::post('/grades', [GradeController::class, 'store'])
    ->name('grades.store')
    ->middleware(['auth', 'role:teacher,admin']);

Route::get('/grades/{grade}/edit', [GradeController::class, 'edit'])
    ->middleware(['auth', 'role:teacher,admin'])
    ->name('grades.edit');

Route::put('/grades/{grade}', [GradeController::class, 'update'])
    ->middleware(['auth', 'role:teacher,admin'])
    ->name('grades.update');

Route::get('/grades/{grade}/history', [GradeController::class, 'history'])
    ->middleware('auth')
    ->name('grades.history');

Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy')
    ->middleware(['auth', 'role:admin']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');