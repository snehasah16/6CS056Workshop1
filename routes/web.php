
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;


// HOME PAGE

Route::get('/', function () {
    return redirect()->route('login');
});


// GUEST ROUTES

Route::middleware('guest')->group(function () {

    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


// AUTHENTICATED ROUTES

Route::middleware('auth')->group(function () {

    // Logout route (POST request)
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Student resource routes
    Route::resource('students', StudentController::class);

    // Course resource routes
    Route::resource('courses', CourseController::class);

});
