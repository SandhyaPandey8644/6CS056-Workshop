<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Home page
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('courses.index')
        : redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Student Data Route
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    // Student CRUD routes
    Route::resource('students', StudentController::class);

    // Course Search Route
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Course CRUD routes
    Route::resource('courses', CourseController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
