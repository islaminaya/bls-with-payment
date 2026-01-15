<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use App\Models\Candidate;
use App\Models\Course;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('home');

Route::get('thankyou', function () {
    return view('thankyou');
})->name('thankyou');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'title' => 'Dashboard',
            'candidates' => Candidate::query()->count(),
            'courses' => Course::query()->count(),
        ]);
    })->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('candidates', CandidateController::class);
    Route::resource('courses', CourseController::class);
});

require __DIR__.'/auth.php';
