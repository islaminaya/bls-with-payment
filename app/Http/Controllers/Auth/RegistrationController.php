<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Course;
use App\Models\Candidate;
use Illuminate\View\View;
use Illuminate\Validation\Rules;
use App\Mail\CandidateRegistered;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\StoreCandidateRequest;

class RegistrationController extends Controller
{
    public function create(): View
    {
        $courses = Course::query()
            ->where('date', '>', now())
            ->orderBy('date', 'asc')
            ->get(['id', 'date']);

        return view('welcome', [
            'courses' => $courses,
        ]);
    }

    public function store(StoreCandidateRequest $request)
    {
        $candidate = Candidate::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'student_number' => $request->input('student_number'),
            'major' => $request->input('major'),
        ]);

        $path = $request->file('receipt')->store('receipts');
        $candidate->courses()->attach(
            $request->input('course_id'), 
            ['receipt_path' => $path]
        );

        $course = $candidate->courses()
            ->where('course_id', $request->input('course_id'))
            ->orderBy('created_at', 'desc')
            ->first();

        Mail::to($candidate->email)->send(new CandidateRegistered($course, $candidate));

        return redirect(route('thankyou', absolute: false));
    }
}
