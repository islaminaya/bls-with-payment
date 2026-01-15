<?php

use App\Http\Controllers\CourseController;
use App\Models\Candidate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CandidateController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', ['title' => 'Dashboard']);
    })->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('candidates', CandidateController::class);
    Route::resource('courses', CourseController::class);
});

require __DIR__.'/auth.php';
