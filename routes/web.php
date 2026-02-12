<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Models\Candidate;
use App\Models\Course;
use Faker\Provider\Payment;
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

Route::get('create', [PaymentController::class, 'create'])->name('pay.create');
Route::post('pay', [PaymentController::class, 'store'])->name('pay.store');

Route::get('callback', [PaymentController::class, 'callback'])->name('pay.callback');
Route::get('page', [PaymentController::class, 'page'])->name('pay.return');
