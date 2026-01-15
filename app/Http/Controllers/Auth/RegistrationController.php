<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCandidateRequest;
use App\Models\Candidate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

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

        if ($request->hasFile('receipt')) {
            $path = $request->file('receipt')->store('receipts');
            $candidate->courses()->attach(
                $request->input('course_id'), 
                ['receipt_path' => $path]
            );
        }else{
            $candidate->courses()->attach($request->input('course_id'));
        }
        // event(new Registered(($user = User::create($validated))));

        return redirect(route('thankyou', absolute: false));
    }
}
