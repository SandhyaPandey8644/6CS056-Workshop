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

// Routes accessible only to guests (not logged-in users)
Route::middleware('guest')->group(function () {

    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Routes accessible only to authenticated users
Route::middleware('auth')->group(function () {

    // Student CRUD routes
    Route::resource('students', StudentController::class);

    // Course CRUD routes
    Route::resource('courses', CourseController::class);

    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

