<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Public homepage
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (Login and Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes (Only logged-in users)
Route::middleware('auth')->group(function () {

    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
